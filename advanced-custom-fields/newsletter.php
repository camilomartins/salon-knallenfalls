<?php
/**
 *  --------------------------------------------------------
 *  Newsletter-Seite: editierbare Textelemente
 *  --------------------------------------------------------
 *  Erscheint im Editor jeder Seite mit dem Template "Newsletter".
 *  Leere Felder fallen auf die bisherigen Standardtexte zurück.
 */

add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_newsletter_page_texts',
        'title' => 'Newsletter – Texte',
        'fields' => array(
            array(
                'key' => 'field_newsletter_headline',
                'label' => 'Überschrift',
                'name' => 'newsletter_headline',
                'type' => 'text',
                'placeholder' => 'Newsletter abonnieren',
            ),
            array(
                'key' => 'field_newsletter_intro',
                'label' => 'Einleitungstext',
                'name' => 'newsletter_intro',
                'type' => 'textarea',
                'rows' => 3,
                'new_lines' => 'br',
                'placeholder' => 'Melde dich für unseren Newsletter an und verpasse keine Veranstaltungen!',
            ),
            array(
                'key' => 'field_newsletter_thank_you',
                'label' => 'Danke-Nachricht nach der Anmeldung',
                'name' => 'newsletter_thank_you',
                'type' => 'textarea',
                'rows' => 3,
                'new_lines' => 'br',
                'placeholder' => 'Vielen Dank für Ihre Anmeldung! Sie erhalten in Kürze eine Bestätigung per E-Mail.',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'pages/page-newsletter.php',
                ),
            ),
        ),
        'position' => 'acf_after_title',
        'style' => 'default',
        'active' => true,
    ));
});
