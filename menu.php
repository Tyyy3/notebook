<?php

function getMenu(): string
{
    $action = $_GET['action'] ?? 'view';
    $sort   = $_GET['sort']   ?? 'added';

    // Основное меню
    $mainItems = [
        'view'   => 'Просмотр',
        'add'    => 'Добавление записи',
        'edit'   => 'Редактирование записи',
        'delete' => 'Удаление записи',
    ];

    $html = '<nav class="menu">';

    foreach ($mainItems as $key => $label) {
        $class = 'menu__link';
        if ($action === $key) {
            $class .= ' menu__link--active';
        }
        $html .= '<a class="' . $class . '" href="?action=' . $key . '">' . $label . '</a>';
    }

    $html .= '</nav>';

    // Дополнительное меню сортировки только для "Просмотра"
    if ($action === 'view') {
        $sortItems = [
            'added'     => 'По порядку добавления',
            'lastname'  => 'По фамилии',
            'birthdate' => 'По дате рождения',
        ];

        $html .= '<div class="submenu">';

        foreach ($sortItems as $key => $label) {
            $class = 'submenu__link';
            if ($sort === $key) {
                $class .= ' submenu__link--active';
            }
            $html .= '<a class="' . $class . '" href="?action=view&sort=' . $key . '">' . $label . '</a>';
        }

        $html .= '</div>';
    }

    return $html;
}