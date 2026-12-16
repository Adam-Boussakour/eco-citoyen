/* Contrats statiques de la configuration du thème. Ne remplace pas un test PHP/WordPress. */
const test=require('node:test');
const assert=require('node:assert/strict');
const fs=require('node:fs');
const path=require('node:path');
const read=file=>fs.readFileSync(path.join(__dirname,'..',file),'utf8');
const php=read('inc/optimisation.php');
const functions=read('functions.php');
const theme=JSON.parse(read('theme.json'));

test('les scripts du thème utilisent la stratégie defer et le pied de page',()=>{
    assert.match(functions,/wp_enqueue_script\( \$handle,[^\n]+array\( 'in_footer' => true, 'strategy' => 'defer' \)/);
    assert.match(functions,/eco_enqueue_js\( 'eco-branche', 'branche.js' \)/);
    assert.equal((functions.match(/\bwp_enqueue_script\(/g)||[]).length,1);
});

test('la police locale WOFF2 conserve la stratégie fallback déjà observée en production',()=>{
    const faces=theme.settings.typography.fontFamilies.flatMap(f=>f.fontFace||[]);
    assert.equal(faces.length,3);
    for(const face of faces){
        assert.equal(face.fontDisplay,'fallback');
        assert.ok(face.src.every(s=>s.endsWith('.woff2')));
    }
});

test('les quatre images sont ciblées sans réécriture générique, seul le potager est mis en lazy',()=>{
    for(const file of ['accueil-velo.webp','potager.webp','inscription-parc.webp','connexion-maison.webp']){
        assert.ok(php.includes("'"+file+"'"));
    }
    assert.match(php,/attachment_url_to_postid\( \$src \)/);
    assert.match(php,/wp_get_attachment_image_srcset\( \$id, 'full' \)/);
    assert.match(php,/if \( 'potager\.webp' === \$nom \) \{\s*\$tags->set_attribute\( 'loading', 'lazy' \)/);
    assert.match(php,/render_block_core\/image/);
});

test('les descriptions sont distinctes et le titre accueil est spécifique',()=>{
    const descriptions=[...php.matchAll(/'([a-z-]+)' => '([^'\n]+)',/g)].filter(m=>['accueil','inscription','connexion','coach','conseils','defis','progres','compte','donnees-personnelles','mentions-legales-et-credits'].includes(m[1]));
    assert.equal(descriptions.length,10);
    assert.equal(new Set(descriptions.map(m=>m[2])).size,10);
    assert.match(php,/document_title_parts/);
    assert.match(functions,/\$description = eco_meta_description\(\);/);
});

test('la protection du cache et l’indexation distinguent les pages privées',()=>{
    assert.match(php,/is_user_logged_in\(\) \|\| is_page\( array_merge\( eco_pages_privees\(\), array\( 'inscription', 'connexion' \) \) \)/);
    assert.match(php,/Cache-Control: no-store, private, max-age=0, must-revalidate/);
    assert.match(php,/wp_robots/);
    assert.match(php,/wp_sitemaps_posts_query_args/);
    assert.match(php,/\$args\['post__not_in'\]/);
});

test('les deux liens PDF sont libellés, les liens sociaux existants restent tels quels',()=>{
    const pattern=read('patterns/eco-accueil-sections.php');
    const footer=read('parts/footer.html');
    assert.match(pattern,/DOP_CahierNRJ-ProfPart1_FR\.pdf#page=25">Bruxelles Environnement \(PDF\)<\/a>/);
    assert.match(pattern,/20201208STO93327_fr\.pdf#page=2">Parlement européen \(PDF\)<\/a>/);
    assert.match(php,/role', 'heading'/);
    assert.match(footer,/https:\/\/www\.facebook\.com\//);
    assert.match(footer,/https:\/\/www\.instagram\.com\//);
});
