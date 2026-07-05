import readline from 'readline'
import fs from 'fs'
import path from 'path'
import crypto from 'crypto'

const rl = readline.createInterface({ input: process.stdin, output: process.stdout })

rl.question('Block name: ', (input) => {
  rl.close()

  const slug = input.trim().toLowerCase()
    .replace(/\s+/g, '-')
    .replace(/[^a-z0-9-]/g, '')
    .replace(/-+/g, '-')
    .replace(/^-|-$/g, '')

  if (!slug) {
    console.error('Invalid block name')
    process.exit(1)
  }

  const title = slug.split('-').filter(Boolean).map(w => w[0].toUpperCase() + w.slice(1)).join(' ')
  const fieldGroup = slug.replace(/-/g, '_') + '_fields'
  const dir = path.join(process.cwd(), 'modules', slug)

  const groupKey      = crypto.createHash('md5').update('group_' + slug).digest('hex').slice(0, 13)
  const groupFieldKey = crypto.createHash('md5').update('field_' + slug + '_group').digest('hex').slice(0, 13)

  if (fs.existsSync(dir)) {
    console.error(`modules/${slug} already exists`)
    process.exit(1)
  }

  fs.mkdirSync(dir)

  fs.writeFileSync(path.join(dir, 'block.json'), JSON.stringify({
    name: `acf/${slug}`,
    title,
    description: `${title} Block`,
    category: 'formatting',
    icon: 'list-view',
    keywords: [slug],
    acf: {
      mode: 'preview',
      renderTemplate: 'template.php',
      blockVersion: 3
    },
    supports: {
      anchor: true,
      color: {
        background: true,
        text: true,
        gradient: true
      },
      spacing: {
        padding: true,
        margin: true,
        blockGap: true
      },
      border: {
        color: true,
        radius: true,
        style: true,
        width: true
      }
    }
  }, null, 2) + '\n')

  fs.writeFileSync(path.join(dir, 'module.php'), `<?php register_block_type(__DIR__);\n`)

  fs.writeFileSync(path.join(dir, 'template.php'), `<?php
$fields = get_field('${fieldGroup}');
?>

<section class="${slug}">
  <!-- TODO: render fields -->
</section>\n`)

  fs.writeFileSync(path.join(dir, 'fields.php'), `<?php
// TODO: Define ACF fields for this block using acf_add_local_field_group().
// Field group key: group_${groupKey}
// Field group name: ${fieldGroup}
// Block: acf/${slug}
`)

  console.log(`\n✓ modules/${slug}/block.json`)
  console.log(`✓ modules/${slug}/module.php`)
  console.log(`✓ modules/${slug}/template.php`)
  console.log(`✓ modules/${slug}/fields.php`)
  console.log(`\nACF field group: "${fieldGroup}"`)
})
