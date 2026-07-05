<?php

/* ─────────────────────────────────────────────────────────────────────────
   Job seeder — callable function + Tools admin page.
   Mirrors the pattern used by the Seed Forms tool.
   ───────────────────────────────────────────────────────────────────────── */

function pd_seed_jobs(): array {
    $results = [];

    /* ── Taxonomy terms ─────────────────────────────────────────────────── */
    $dienstverband_terms = ['Fulltime', 'Parttime', 'Freelance', 'ZZP', 'Stage'];
    foreach ($dienstverband_terms as $term) {
        if (!get_term_by('name', $term, 'dienstverband')) {
            wp_insert_term($term, 'dienstverband');
        }
    }

    /* ── Wipe existing jobs ─────────────────────────────────────────────── */
    $existing = get_posts(['post_type' => 'job', 'posts_per_page' => -1, 'fields' => 'ids']);
    foreach ($existing as $id) {
        wp_delete_post($id, true);
    }

    /* ── Recruiter term ─────────────────────────────────────────────────── */
    $old_recruiters = get_terms(['taxonomy' => 'recruiter', 'hide_empty' => false, 'fields' => 'ids']);
    if (!is_wp_error($old_recruiters)) {
        foreach ($old_recruiters as $rid) {
            wp_delete_term($rid, 'recruiter');
        }
    }

    $recruiter_name     = 'Lennart van der Doelen';
    $recruiter_photo_id = attachment_url_to_postid(home_url('/wp-content/uploads/2026/06/sample-recruiter.png'));
    $res                = wp_insert_term($recruiter_name, 'recruiter');
    $recruiter_term_id  = is_wp_error($res) ? 0 : (int) $res['term_id'];

    if ($recruiter_term_id) {
        $rec_term_obj = get_term($recruiter_term_id, 'recruiter');
        update_field('first_name', 'Lennart',              $rec_term_obj);
        update_field('last_name',  'van der Doelen',       $rec_term_obj);
        update_field('role',       'Managing Consultant',  $rec_term_obj);
        update_field('phone',      '06 12 34 56 78',       $rec_term_obj);
        update_field('email',      'lennart@bedrijf.nl',   $rec_term_obj);
        if ($recruiter_photo_id) {
            update_field('photo', $recruiter_photo_id, $rec_term_obj);
        }
        if (function_exists('sp_recruiter_sync_name_slug')) {
            sp_recruiter_sync_name_slug($recruiter_term_id);
        }
    }

    /* ── Shared lorem ipsum content ────────────────────────────────────── */
    $intro = '<p>Met ruim tien jaar ervaring in de technische dienstverlening is onze opdrachtgever een solide en betrouwbare werkgever. Vakmanschap staat centraal en er wordt sterk geloofd in de kracht van mensen, teams en klanten. De organisatie blijft doen waar zij goed in is en kijkt tegelijkertijd vooruit. Zo worden continu innovatieve en duurzame oplossingen toegevoegd aan het dienstenportfolio, onder andere op het gebied van energietransitie, digitalisering en slimme samenwerking met strategische partners.</p>';

    $body_text = '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.</p>';

    // Content = simple rich text body with headings + bullets.
    $content = '<h2>Over de organisatie</h2>' . $body_text
        . '<h2>Onze ideale kandidaat</h2>' . $body_text
        . '<h2>Dit hebben we te bieden</h2><ul><li>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore.</li><li>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt labore et dolore magna aliqua.</li><li>Dolor sit amet consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</li></ul>'
        . '<h2>Jouw ideale werkomgeving</h2>' . $body_text;

    /* ── Job posts ──────────────────────────────────────────────────────── */
    $dienstverband_labels = [
        'fulltime'   => 'Fulltime',
        'parttime'   => 'Parttime',
        'freelance'  => 'Freelance',
        'zzp'        => 'ZZP',
        'internship' => 'Stage',
    ];

    foreach (pd_seed_job_definitions() as $job) {
        $post_id = wp_insert_post([
            'post_type'    => 'job',
            'post_status'  => 'publish',
            'post_title'   => $job['title'],
            'post_excerpt' => $job['excerpt'],
            'post_content' => $job['description'],
        ]);

        if (!$post_id || is_wp_error($post_id)) {
            $results[] = ['action' => 'failed', 'title' => $job['title'], 'id' => 0, 'reason' => 'wp_insert_post failed'];
            continue;
        }

        update_field('title',          $job['title'],    $post_id);
        update_field('excerpt',        $job['excerpt'],  $post_id);
        update_field('description',    $intro,           $post_id);
        update_field('location',       $job['location'], $post_id);
        update_field('city',           $job['city'] ?? '', $post_id);
        update_field('salary',         $job['salary'],   $post_id);
        update_field('content',        $content,         $post_id);
        update_field('uitgelicht',     $job['uitgelicht']     ?? 0, $post_id);
        update_field('internal_job',   $job['internal_job']   ?? 0, $post_id);

        // Pie chart ("Zo ziet je dag eruit") — optional per job definition.
        if (!empty($job['pie'])) {
            update_field('pie_heading', $job['pie']['heading'] ?? '', $post_id);
            update_field('pie_parts',   $job['pie']['parts']   ?? [], $post_id);
        }

        $dienstverband = $dienstverband_labels[$job['employment_type']] ?? '';
        if ($dienstverband) {
            $term = get_term_by('name', $dienstverband, 'dienstverband');
            if ($term) wp_set_object_terms($post_id, [(int) $term->term_id], 'dienstverband');
        }

        $odr_term = get_term_by('name', $job['opdrachtgever'], 'opdrachtgever');
        if (!$odr_term) {
            $ins = wp_insert_term($job['opdrachtgever'], 'opdrachtgever');
            $odr_id = is_wp_error($ins) ? 0 : (int) $ins['term_id'];
        } else {
            $odr_id = (int) $odr_term->term_id;
        }
        if ($odr_id) wp_set_object_terms($post_id, [$odr_id], 'opdrachtgever');

        if ($recruiter_term_id) {
            wp_set_object_terms($post_id, [$recruiter_term_id], 'recruiter');
        }

        $results[] = ['action' => 'created', 'title' => $job['title'], 'id' => $post_id, 'reason' => $job['opdrachtgever']];
    }

    return $results;
}

function pd_seed_job_definitions(): array {
    return [
        [
            'title'           => 'Teamleider Financiële Administratie',
            'excerpt'         => 'Je geeft leiding aan het administratieteam en bewaakt de kwaliteit van de financiële processen. Je combineert inhoudelijke expertise met sterk peoplemanagement.',
            'description'     => '<p>Als Teamleider Financiële Administratie ben je verantwoordelijk voor de dagelijkse aansturing van het team en de continuïteit van de financiële administratie. Je coacht medewerkers, signaleert verbeterpunten en rapporteert aan de Finance Manager.</p>',
            'location'        => ['address' => 'Westerdorpsstraat 68, 3871 AZ Hoevelaken', 'lat' => 52.1574, 'lng' => 5.3891],
            'city'            => 'Hoevelaken',
            'employment_type' => 'fulltime',
            'salary'          => '€6.000,- tot €7.000,-',
            'opdrachtgever'   => 'Fincotec Nederland BV',
            'uitgelicht'      => 1,
            'pie'             => [
                'heading' => "Zo ziet\nje dag eruit",
                'parts'   => [
                    ['percentage' => 30, 'title' => 'Coachen van teamleden',       'description' => 'Je begeleidt medewerkers in hun dagelijkse werkzaamheden en zorgt dat iedereen goed in zijn vel zit. Je voert regelmatig één-op-één gesprekken, geeft constructieve feedback en helpt collega\'s groeien in hun rol. Jij bent de schakel tussen het team en de organisatie — je signaleert vroegtijdig wanneer iemand vastloopt en zorgt dat de onderlinge samenwerking soepel blijft verlopen.'],
                    ['percentage' => 25, 'title' => 'Financiële rapportages',       'description' => 'Je bewaakt de kwaliteit en tijdigheid van de maand- en kwartaalrapportages. Je controleert cijfers, analyseert afwijkingen ten opzichte van de begroting en zorgt dat de Finance Manager altijd een betrouwbaar en volledig beeld heeft van de financiële stand van zaken. Nauwkeurigheid en overzicht houden staan hierbij centraal.'],
                    ['percentage' => 20, 'title' => 'Overleg en afstemming',        'description' => 'Je schakelt dagelijks met controllers, directie en andere afdelingen om processen soepel te laten verlopen. Je bereidt vergaderingen voor, neemt deel aan financieel overleg en zorgt dat besluiten worden vertaald naar concrete acties binnen het team. Heldere communicatie is hierbij jouw sterkste wapen.'],
                    ['percentage' => 15, 'title' => 'Procesoptimalisatie',          'description' => 'Je analyseert continu de bestaande administratieve processen en stelt jezelf de vraag: kan dit efficiënter? Je signaleert knelpunten, doet verbetervoorstellen en implementeert aanpassingen die de werkdruk verlagen en de kwaliteit van de output verhogen. Je werkt hierbij nauw samen met IT en de controller.'],
                    ['percentage' => 10, 'title' => 'Administratieve aansturing',    'description' => 'Je bewaakt de dagelijkse planning van het team, verdeelt werkzaamheden op basis van capaciteit en zorgt dat deadlines worden gehaald zonder dat kwaliteit in het gedrang komt. Je houdt grip op de voortgang en grijpt tijdig in wanneer de workload uit balans raakt.'],
                ],
            ],
        ],
        [
            'title'           => 'JR Telecom Engineer',
            'excerpt'         => 'Je ondersteunt bij de aanleg, configuratie en het beheer van telecominfrastructuur. Je werkt nauw samen met senior engineers en groeit snel in een technisch gedreven omgeving.',
            'description'     => '<p>Als Junior Telecom Engineer werk je aan de installatie en het onderhoud van telecomnetwerken. Je assisteert bij troubleshooting, voert configuraties uit en leert de ins en outs van IT-infrastructuur in een professionele werkomgeving.</p>',
            'location'        => ['address' => 'Snipperlingsdijk 4, 7417 BJ Deventer', 'lat' => 52.2559, 'lng' => 6.1553],
            'city'            => 'Deventer',
            'employment_type' => 'fulltime',
            'salary'          => '€2.800,- tot €3.400,-',
            'opdrachtgever'   => 'Telstroom Infra BV',
        ],
        [
            'title'           => 'Financial Controller',
            'excerpt'         => 'Je bent verantwoordelijk voor de financiële rapportages en analyses. Je ondersteunt het management bij budgettering en strategische besluitvorming.',
            'description'     => '<p>Als Financial Controller ben je verantwoordelijk voor de maand- en kwartaalrapportages, de budgetcyclus en de financiële analyse. Je signaleert afwijkingen, adviseert over kostenbesparingen en werkt nauw samen met het senior management.</p>',
            'location'        => ['address' => 'Dierensteinweg 30, 2991 XV Barendrecht', 'lat' => 51.8550, 'lng' => 4.5360],
            'city'            => 'Barendrecht',
            'employment_type' => 'fulltime',
            'salary'          => '€4.500,- tot €6.000,-',
            'opdrachtgever'   => 'Meridian Finance Groep',
        ],
        [
            'title'           => 'Managed Service Engineer',
            'excerpt'         => 'Je beheert en optimaliseert de IT-infrastructuur van klanten op afstand en on-site. Je lost incidenten op, voert changes uit en draagt bij aan de servicekwaliteit.',
            'description'     => '<p>Als Managed Service Engineer ben je verantwoordelijk voor het beheer van netwerken, servers en systemen van onze klanten. Je monitort de omgevingen proactief, lost storingen op en adviseert over verbeteringen in de infrastructuur.</p>',
            'location'        => ['address' => 'Ekkersrijt 2033, 5692 BA Son en Breugel', 'lat' => 51.5136, 'lng' => 5.4983],
            'city'            => 'Son en Breugel',
            'employment_type' => 'fulltime',
            'salary'          => '€3.000,- tot €4.200,-',
            'opdrachtgever'   => 'NetGuard IT Services',
        ],
        [
            'title'           => 'Accountmanager Binnendienst',
            'excerpt'         => 'Je beheert een eigen klantenportefeuille en bent het eerste aanspreekpunt voor onze relaties. Je signaleert kansen en bouwt langdurige samenwerkingen op.',
            'description'     => '<p>Als Accountmanager Binnendienst ben je verantwoordelijk voor het onderhouden en uitbouwen van bestaande klantrelaties. Je verwerkt offertes, volgt orders op en schakelt intern met de buitendienst en logistiek.</p><p>Je werkt in een commercieel gedreven team en draagt direct bij aan de omzetdoelstellingen.</p>',
            'location'        => ['address' => 'Gustav Mahlerlaan 10, 1082 PP Amsterdam', 'lat' => 52.3727, 'lng' => 4.8936],
            'city'            => 'Amsterdam',
            'employment_type' => 'fulltime',
            'salary'          => '€3.000 – €3.800 per maand',
            'opdrachtgever'   => 'Retailgroep Nederland BV',
            'internal_job'    => 1,
        ],
        [
            'title'           => 'Financieel Administrateur',
            'excerpt'         => 'Je verwerkt de dagelijkse financiële administratie en zorgt voor accurate rapportages. Je werkt nauw samen met de controller en ondersteunt de maandafsluiting.',
            'description'     => '<p>Als Financieel Administrateur verwerk je inkomende en uitgaande facturen, voer je bankafschriften in en ondersteun je bij de maandelijkse afsluiting. Je signaleert afwijkingen en rapporteert aan de controller.</p><p>Nauwkeurigheid en een sterk cijfermatig inzicht zijn onmisbaar in deze rol.</p>',
            'location'        => ['address' => 'Weena 690, 3012 CN Rotterdam', 'lat' => 51.9226, 'lng' => 4.4793],
            'city'            => 'Rotterdam',
            'employment_type' => 'parttime',
            'salary'          => '€2.600 – €3.200 per maand',
            'opdrachtgever'   => 'Portfinance Groep',
        ],
        [
            'title'           => 'HR Medewerker',
            'excerpt'         => 'Je ondersteunt de HR-afdeling bij werving, onboarding en personeelsbeheer. Je bent een vraagbaak voor medewerkers en draagt bij aan een positieve werkcultuur.',
            'description'     => '<p>Als HR Medewerker ondersteun je de HR Business Partners bij alle operationele HR-taken. Je beheert personeelsdossiers, coördineert de onboarding van nieuwe medewerkers en beantwoordt vragen van collega\'s over arbeidsvoorwaarden en beleid.</p>',
            'location'        => ['address' => 'Stadsplateau 1, 3521 AZ Utrecht', 'lat' => 52.0907, 'lng' => 5.1214],
            'city'            => 'Utrecht',
            'employment_type' => 'fulltime',
            'salary'          => '€2.800 – €3.500 per maand',
            'opdrachtgever'   => 'Nexus People Solutions',
            'internal_job'    => 1,
        ],
        [
            'title'           => 'Logistiek Coördinator',
            'excerpt'         => 'Je coördineert de in- en uitgaande goederenstromen en bewaakt de levertijden. Je schakelt dagelijks met leveranciers, magazijn en de binnendienst.',
            'description'     => '<p>Als Logistiek Coördinator zorg je voor een vlekkeloze doorstroom van goederen. Je plant transporten, communiceert met vervoerders en lost dagelijkse operationele issues op. Je houdt overzicht in een dynamische omgeving en werkt nauw samen met inkoop en warehouse.</p>',
            'location'        => ['address' => 'Bezuidenhoutseweg 12, 2594 AV Den Haag', 'lat' => 52.0796, 'lng' => 4.3115],
            'city'            => 'Den Haag',
            'employment_type' => 'fulltime',
            'salary'          => '€3.200 – €4.000 per maand',
            'opdrachtgever'   => 'TransDirect Logistics BV',
            'internal_job'    => 1,
        ],
        [
            'title'           => 'Projectmanager ICT',
            'excerpt'         => 'Je leidt complexe IT-projecten van initiatie tot oplevering en bewaakt planning, budget en kwaliteit. Je schakelt moeiteloos tussen techniek en business.',
            'description'     => '<p>Als Projectmanager ICT ben je verantwoordelijk voor het succesvol opleveren van technische projecten. Je werkt volgens agile/scrum methodieken, stuurt multidisciplinaire teams aan en communiceert helder naar stakeholders op alle niveaus.</p>',
            'location'        => ['address' => 'Fellenoord 130, 5611 ZB Eindhoven', 'lat' => 51.4393, 'lng' => 5.4796],
            'city'            => 'Eindhoven',
            'employment_type' => 'fulltime',
            'salary'          => '€4.000 – €5.200 per maand',
            'opdrachtgever'   => 'Bluecore IT Solutions',
        ],
        [
            'title'           => 'Medewerker Klantenservice',
            'excerpt'         => 'Je bent het visitekaartje van onze organisatie en helpt klanten snel en vriendelijk verder. Je behandelt vragen via telefoon, e-mail en chat.',
            'description'     => '<p>Als Medewerker Klantenservice verwerk je vragen en klachten van klanten via diverse kanalen. Je zoekt naar oplossingen, escaleert waar nodig en draagt bij aan een hoge klanttevredenheid. Je werkt in een hecht team met een open en informele sfeer.</p>',
            'location'        => ['address' => 'Claudius Prinsenlaan 126, 4818 CP Breda', 'lat' => 51.5897, 'lng' => 4.7758],
            'city'            => 'Breda',
            'employment_type' => 'parttime',
            'salary'          => '€2.200 – €2.700 per maand',
            'opdrachtgever'   => 'Servicepoint Nederland',
        ],
        [
            'title'           => 'Marketing Specialist',
            'excerpt'         => 'Je ontwikkelt en voert marketingcampagnes uit en analyseert de resultaten. Je werkt samen met het sales- en designteam om de merkbeleving te versterken.',
            'description'     => '<p>Als Marketing Specialist ben je verantwoordelijk voor online en offline marketingactiviteiten. Je beheert sociale media, schrijft content, coördineert campagnes en rapporteert over KPI\'s. Je denkt strategisch en handelt operationeel.</p>',
            'location'        => ['address' => 'Kenaupark 15, 2011 MR Haarlem', 'lat' => 52.3814, 'lng' => 4.6361],
            'city'            => 'Haarlem',
            'employment_type' => 'fulltime',
            'salary'          => '€3.000 – €4.000 per maand',
            'opdrachtgever'   => 'BrandForce Agency',
            'internal_job'    => 1,
        ],
        [
            'title'           => 'Technisch Tekenaar',
            'excerpt'         => 'Je maakt technische 2D- en 3D-tekeningen op basis van ontwerpen en specificaties. Je werkt nauw samen met engineers en zorgt voor correcte documentatie.',
            'description'     => '<p>Als Technisch Tekenaar vertaal je technische concepten naar gedetailleerde werktekeningen in AutoCAD of SolidWorks. Je controleert maatvoering, werkt revisies bij en draagt zorg voor een actueel tekenarchief.</p>',
            'location'        => ['address' => 'Spoorlaan 350, 5038 CC Tilburg', 'lat' => 51.5557, 'lng' => 5.0913],
            'city'            => 'Tilburg',
            'employment_type' => 'fulltime',
            'salary'          => '€3.400 – €4.200 per maand',
            'opdrachtgever'   => 'Brabant Machinebouw BV',
        ],
        [
            'title'           => 'Inkoper',
            'excerpt'         => 'Je selecteert leveranciers, onderhandelt over prijzen en bewaakt de beschikbaarheid van materialen. Je optimaliseert inkoopprocessen en bouwt duurzame relaties op.',
            'description'     => '<p>Als Inkoper ben je verantwoordelijk voor het selecteren en contracteren van leveranciers. Je voert prijsonderhandelingen, bewaakt levertijden en zorgt voor de beschikbaarheid van materialen en diensten binnen budget.</p>',
            'location'        => ['address' => 'P.J. Oudweg 4, 1314 CH Almere', 'lat' => 52.3700, 'lng' => 5.2200],
            'city'            => 'Almere',
            'employment_type' => 'fulltime',
            'salary'          => '€3.100 – €3.900 per maand',
            'opdrachtgever'   => 'ProcureNow Nederland',
        ],
        [
            'title'           => 'Medewerker Personeelszaken',
            'excerpt'         => 'Je beheert personeelsdossiers, verwerkt mutaties en ondersteunt bij arbeidsrechtelijke vraagstukken. Je werkt zelfstandig en bent een betrouwbare sparringpartner.',
            'description'     => '<p>Als Medewerker Personeelszaken verwerk je alle HR-mutaties in het systeem, ondersteun je bij contractbeheer en beantwoord je vragen op het gebied van arbeidsrecht en arbeidsvoorwaarden. Je werkt secuur en discreet.</p>',
            'location'        => ['address' => 'Ubbo Emmiussingel 19, 9711 BB Groningen', 'lat' => 53.2194, 'lng' => 6.5665],
            'city'            => 'Groningen',
            'employment_type' => 'parttime',
            'salary'          => '€2.700 – €3.400 per maand',
            'opdrachtgever'   => 'Noordster Groep',
        ],
        [
            'title'           => 'Software Developer',
            'excerpt'         => 'Ontwikkelt en onderhoudt hoogwaardige applicaties. Je werkt binnen een agile team aan technische oplossingen die schaalbaar en toekomstgericht zijn.',
            'description'     => '<p>Als Software Developer werk je aan de ontwikkeling en het onderhoud van webapplicaties. Je schrijft schone, testbare code, neemt deel aan code reviews en draagt actief bij aan de technische architectuur van het product.</p>',
            'location'        => ['address' => 'Piet Heinkade 55, 1019 GM Amsterdam', 'lat' => 52.3727, 'lng' => 4.8936],
            'city'            => 'Amsterdam',
            'employment_type' => 'fulltime',
            'salary'          => '€4.200 – €5.500 per maand',
            'opdrachtgever'   => 'Stacklab Digital BV',
            'internal_job'    => 1,
        ],
        [
            'title'           => 'Data Analist',
            'excerpt'         => 'Je analyseert grote datasets en vertaalt inzichten naar concrete aanbevelingen voor het management. Je werkt met moderne BI-tools en SQL.',
            'description'     => '<p>Als Data Analist ben je verantwoordelijk voor het verzamelen, verwerken en analyseren van bedrijfsdata. Je bouwt dashboards, voert ad-hoc analyses uit en presenteert bevindingen aan stakeholders om datagedreven beslissingen te ondersteunen.</p>',
            'location'        => ['address' => 'Croeselaan 18, 3521 CB Utrecht', 'lat' => 52.0907, 'lng' => 5.1214],
            'city'            => 'Utrecht',
            'employment_type' => 'fulltime',
            'salary'          => '€3.500 – €4.500 per maand',
            'opdrachtgever'   => 'Datawise Analytics',
        ],
        [
            'title'           => 'UX/UI Designer',
            'excerpt'         => 'Je ontwerpt intuïtieve en visueel aantrekkelijke interfaces voor onze digitale producten. Je voert gebruikersonderzoek uit en werkt nauw samen met developers.',
            'description'     => '<p>Als UX/UI Designer vertaal je gebruikersbehoeften naar heldere en aantrekkelijke ontwerpen. Je maakt wireframes, prototypes en hi-fi designs in Figma. Je werkt iteratief en test ontwerpen continu met gebruikers.</p>',
            'location'        => ['address' => 'Wilhelminakade 123, 3072 AP Rotterdam', 'lat' => 51.9226, 'lng' => 4.4793],
            'city'            => 'Rotterdam',
            'employment_type' => 'fulltime',
            'salary'          => '€3.200 – €4.200 per maand',
            'opdrachtgever'   => 'PixelStudio Rotterdam',
        ],
        [
            'title'           => 'Recruiter',
            'excerpt'         => 'Je werft en selecteert kandidaten voor uiteenlopende functies. Je bouwt een sterk netwerk op en zorgt voor een uitstekende kandidaatervaring.',
            'description'     => '<p>Als Recruiter ben je verantwoordelijk voor het volledige wervingsproces: van vacatureintake tot aanbieding. Je voert intakegesprekken, screent cv\'s, begeleidt sollicitatiegesprekken en adviseert hiring managers over de beste match.</p>',
            'location'        => ['address' => 'Prinses Beatrixlaan 582, 2595 BM Den Haag', 'lat' => 52.0796, 'lng' => 4.3115],
            'city'            => 'Den Haag',
            'employment_type' => 'fulltime',
            'salary'          => '€2.900 – €3.700 per maand',
            'opdrachtgever'   => 'TalentBridge Den Haag',
        ],
        [
            'title'           => 'Juridisch Medewerker',
            'excerpt'         => 'Je ondersteunt de juridische afdeling bij het opstellen en beoordelen van contracten. Je bewaakt juridische risico\'s en adviseert interne stakeholders.',
            'description'     => '<p>Als Juridisch Medewerker ondersteun je de afdeling bij contractbeheer, juridisch onderzoek en het opstellen van adviezen. Je beoordeelt overeenkomsten op risico\'s en zorgt voor naleving van wet- en regelgeving.</p>',
            'location'        => ['address' => 'Zuidplein 36, 1077 XV Amsterdam', 'lat' => 52.3727, 'lng' => 4.8936],
            'city'            => 'Amsterdam',
            'employment_type' => 'fulltime',
            'salary'          => '€3.300 – €4.100 per maand',
            'opdrachtgever'   => 'LexPartners Amsterdam',
        ],
        [
            'title'           => 'Operations Manager',
            'excerpt'         => 'Je bent verantwoordelijk voor de dagelijkse operationele processen en stuurt een team van specialisten aan. Je optimaliseert werkwijzen en bewaakt KPI\'s.',
            'description'     => '<p>Als Operations Manager stuur je het operationele team aan en zorg je voor een efficiënte bedrijfsvoering. Je analyseert processen, implementeert verbeteringen en rapporteert aan het management over prestaties en knelpunten.</p>',
            'location'        => ['address' => 'Kennedyplein 200, 5611 ZT Eindhoven', 'lat' => 51.4393, 'lng' => 5.4796],
            'city'            => 'Eindhoven',
            'employment_type' => 'fulltime',
            'salary'          => '€4.500 – €5.800 per maand',
            'opdrachtgever'   => 'Eindhoven Operations Group',
        ],
        [
            'title'           => 'Medewerker Backoffice',
            'excerpt'         => 'Je verwerkt administratieve taken nauwkeurig en ondersteunt verschillende afdelingen. Je werkt gestructureerd en houdt van overzicht en regelmaat.',
            'description'     => '<p>Als Medewerker Backoffice ben je de administratieve spil van de organisatie. Je verwerkt orders, beheert het archief, ondersteunt bij facturatie en zorgt voor een nauwkeurige dataverwerking in de bedrijfssystemen.</p>',
            'location'        => ['address' => 'Zijlweg 148, 2015 BJ Haarlem', 'lat' => 52.3814, 'lng' => 4.6361],
            'city'            => 'Haarlem',
            'employment_type' => 'parttime',
            'salary'          => '€2.400 – €2.900 per maand',
            'opdrachtgever'   => 'AdminSupport Noord-Holland',
        ],
        [
            'title'           => 'Teamleider Productie',
            'excerpt'         => 'Je leidt een productieteam en zorgt voor een veilige en efficiënte werkomgeving. Je signaleert knelpunten en werkt continu aan procesverbetering.',
            'description'     => '<p>Als Teamleider Productie ben je verantwoordelijk voor de dagelijkse aansturing van het productieteam. Je bewaakt de planning, kwaliteit en veiligheid op de werkvloer en werkt continu aan de verbetering van productieprocessen.</p>',
            'location'        => ['address' => 'Ringbaan Oost 102, 5013 CD Tilburg', 'lat' => 51.5557, 'lng' => 5.0913],
            'city'            => 'Tilburg',
            'employment_type' => 'fulltime',
            'salary'          => '€3.600 – €4.400 per maand',
            'opdrachtgever'   => 'Brabant Machinebouw BV',
        ],
        [
            'title'           => 'Communicatieadviseur',
            'excerpt'         => 'Je ontwikkelt communicatiestrategieën en -materialen voor interne en externe doelgroepen. Je bewaakt de tone of voice en versterkt de merkidentiteit.',
            'description'     => '<p>Als Communicatieadviseur ben je verantwoordelijk voor de communicatiestrategie en -uitvoering. Je schrijft persberichten, coördineert campagnes, adviseert het management en bent woordvoerder bij mediavragen.</p>',
            'location'        => ['address' => 'Radesingel 6, 9711 EJ Groningen', 'lat' => 53.2194, 'lng' => 6.5665],
            'city'            => 'Groningen',
            'employment_type' => 'fulltime',
            'salary'          => '€3.100 – €4.000 per maand',
            'opdrachtgever'   => 'Noordster Groep',
        ],
        [
            'title'           => 'Financieel Controller',
            'excerpt'         => 'Je bent verantwoordelijk voor de financiële rapportages en analyses. Je ondersteunt het management bij budgettering en strategische besluitvorming.',
            'description'     => '<p>Als Financieel Controller ben je verantwoordelijk voor de maand- en kwartaalrapportages, de budgetcyclus en de financiële analyse. Je signaleert afwijkingen, adviseert over kostenbesparingen en werkt nauw samen met het senior management.</p>',
            'location'        => ['address' => 'Randstad 20, 1314 BC Almere', 'lat' => 52.3700, 'lng' => 5.2200],
            'city'            => 'Almere',
            'employment_type' => 'fulltime',
            'salary'          => '€4.000 – €5.000 per maand',
            'opdrachtgever'   => 'Portfinance Groep',
        ],
    ];
}

/* ─────────────────────────────────────────────────────────────────────────
   Tools → Seed Jobs — wp-admin page
   ───────────────────────────────────────────────────────────────────────── */

add_action('admin_menu', function () {
    if (!pd_is_local()) return; // dev-only tool — hidden off .local
    add_management_page(
        'Seed Jobs',
        'Seed Jobs',
        'manage_options',
        'pd-seed-jobs',
        'pd_render_seed_jobs_page'
    );
});

function pd_render_seed_jobs_page(): void {
    if (!current_user_can('manage_options')) {
        wp_die('Insufficient permissions.');
    }

    $results     = null;
    $jobs_count  = count(pd_seed_job_definitions());

    if (
        isset($_POST['pd_seed_jobs_submit'])
        && check_admin_referer('pd_seed_jobs_action', 'pd_seed_jobs_nonce')
    ) {
        $results = pd_seed_jobs();
    }

    $current_count = wp_count_posts('job')->publish ?? 0;
    ?>
    <div class="wrap">
        <h1>Seed Jobs</h1>
        <p style="max-width: 720px;">
            Deletes all existing job posts and recreates them from the theme's seed
            definitions. Also seeds the
            <strong>dienstverband</strong> taxonomy terms and the recruiter term.
            <strong>This is destructive</strong> — any manually created jobs will be deleted.
        </p>

        <div class="notice notice-warning" style="max-width: 720px;">
            <p>
                <strong><?php echo (int) $current_count; ?> job post(s)</strong> currently in the database.
                Running the seed will delete all of them and insert <?php echo $jobs_count; ?> fresh ones.
            </p>
        </div>

        <?php if ($results !== null) :
            $created = array_filter($results, fn($r) => $r['action'] === 'created');
            $failed  = array_filter($results, fn($r) => $r['action'] === 'failed');
        ?>
            <div class="notice notice-success" style="max-width: 720px;">
                <p>
                    <strong><?php echo count($created); ?> job(s) created<?php echo count($failed) ? ', ' . count($failed) . ' failed' : ''; ?>.</strong>
                </p>
                <table class="widefat striped" style="margin-top: 8px;">
                    <thead>
                        <tr>
                            <th style="width: 90px;">Status</th>
                            <th>Title</th>
                            <th style="width: 70px;">Post ID</th>
                            <th>Opdrachtgever</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $row) :
                            $color = $row['action'] === 'created' ? '#46b450' : '#d63c3c';
                        ?>
                            <tr>
                                <td><strong style="color: <?php echo esc_attr($color); ?>;"><?php echo esc_html(strtoupper($row['action'])); ?></strong></td>
                                <td><?php echo esc_html($row['title']); ?></td>
                                <td><?php echo $row['id'] ? (int) $row['id'] : '—'; ?></td>
                                <td><em><?php echo esc_html($row['reason'] ?? ''); ?></em></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <form method="post" style="margin-top: 24px;">
            <?php wp_nonce_field('pd_seed_jobs_action', 'pd_seed_jobs_nonce'); ?>
            <label style="display:flex; align-items:center; gap:8px; margin-bottom:12px; font-weight:600;">
                <input type="checkbox" id="pd_seed_jobs_confirm">
                I understand this will delete all existing jobs and cannot be undone.
            </label>
            <?php submit_button('Seed jobs', 'primary large', 'pd_seed_jobs_submit', false, ['id' => 'pd_seed_jobs_btn', 'disabled' => 'disabled']); ?>
        </form>
        <script>
        document.getElementById('pd_seed_jobs_confirm').addEventListener('change', function () {
            document.getElementById('pd_seed_jobs_btn').disabled = !this.checked;
        });
        </script>
    </div>
    <?php
}
