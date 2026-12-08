<?php
return [
    'navigation' => 'News',
    'title' => 'News',
    'record' => 'News',
    'records' => 'News',
    'fields' => [
        'identifier' => 'Internal name',
        'headline' => 'Headline',
        'creator' => 'Creator',
        'published_at' => 'Published at'
    ],
    'filters' => [
        'type' => 'Type',
        'published' => 'State',
        'published_values' => [
            'published' => 'Only published',
            'unpublished' => 'Only draft',
        ]
    ]

];
