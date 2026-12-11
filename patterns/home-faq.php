<?php
/**
 * Title: Home · Preguntas frecuentes
 * Slug: cmj/home-faq
 * Categories: cmj
 * Description: Preguntas frecuentes con <details> nativo; alimentan el FAQPage del JSON-LD.
 *
 * @package cerrajeros-majadahonda
 */

echo cmj_section(
	'Preguntas frecuentes sobre cerrajeros en Majadahonda',
	'<!-- wp:cmj/faq {"set":"home"} /-->' . "\n",
	'sec--faq',
	'Dudas habituales',
	'preguntas-frecuentes'
);
