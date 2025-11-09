<?php
if (!defined(constant_name: 'ABSPATH')) {
    exit;
}

function mk_register_acf_fields(): void
{

    if (!function_exists(function: 'acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key' => 'group_ksiazki_info',
        'title' => 'Informacje o książce',
        'fields' => [
            // Author
            [
                'key' => 'field_ksiazki_autor',
                'label' => 'Autor książki',
                'name' => 'book_author',
                'type' => 'text',
            ],
            // Year
            [
                'key' => 'field_ksiazki_rok',
                'label' => 'Rok wydania',
                'name' => 'book_year',
                'type' => 'number',
            ],
            // Genre
            [
                'key' => 'field_ksiazki_gatunek',
                'label' => 'Gatunek',
                'name' => 'book_genre',
                'type' => 'select',
                'choices' => [
                    'fantasy' => 'Fantastyka',
                    'sci-fi' => 'Science Fiction',
                    'dystopian' => 'Dystopia',
                    'crime' => 'Kryminał',
                    'thriller' => 'Thriller / Sensacja',
                    'mystery' => 'Zagadka / Tajemnica',
                    'horror' => 'Horror',
                    'romance' => 'Romans',
                    'historical_fiction' => 'Powieść historyczna',
                    'literary_fiction' => 'Literatura piękna',
                    'young_adult' => 'Literatura młodzieżowa (YA)',
                    'childrens' => 'Literatura dziecięca',
                    'non_fiction' => 'Literatura faktu',
                    'biography' => 'Biografia / Autobiografia',
                    'history' => 'Historyczna (faktu)',
                    'science' => 'Naukowa / Popularnonaukowa',
                    'self_help' => 'Poradnik / Rozwój osobisty',
                    'poetry' => 'Poezja',
                    'other' => 'Inny',
                ],
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'books',
                ],
            ],
        ],
    ]);
}
add_action('acf/init', 'mk_register_acf_fields');