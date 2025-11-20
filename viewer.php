<?php

function getContactsTable(PDO $pdo, string $sort = 'added', int $page = 1): string
{
    $perPage = 10;

    // Безопасное определение сортировки
    $allowedSorts = [
        'lastname' => 'last_name ASC, first_name ASC',
        'birthdate' => 'birthdate ASC',
        'added' => 'id ASC'
    ];
    $orderBy = $allowedSorts[$sort] ?? $allowedSorts['added'];
    $sort = array_search($orderBy, $allowedSorts, true) ?: 'added';

    // Получение общего количества записей
    $stmt = $pdo->query('SELECT COUNT(*) AS cnt FROM contacts');
    $total = (int)$stmt->fetchColumn();

    if ($total === 0) {
        return '<p>Записей пока нет.</p>';
    }

    // Коррекция текущей страницы
    $totalPages = (int)ceil($total / $perPage);
    $page = max(1, min($page, $totalPages));

    $offset = ($page - 1) * $perPage;

    // Подготовка запроса с безопасными параметрами
    $sql = "SELECT * FROM contacts ORDER BY $orderBy LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Построение HTML таблицы
    $headers = ['Фамилия', 'Имя', 'Отчество', 'Пол', 'Дата рождения', 'Телефон', 'Адрес', 'E-mail', 'Комментарий'];
    $html = '<table class="contacts-table"><tr>';
    foreach ($headers as $header) {
        $html .= "<th>$header</th>";
    }
    $html .= '</tr>';

    foreach ($rows as $row) {
        $html .= '<tr>';
        foreach (['last_name', 'first_name', 'middle_name', 'gender', 'birthdate', 'phone', 'address', 'email', 'comment'] as $field) {
            $html .= '<td>' . htmlspecialchars($row[$field] ?? '', ENT_QUOTES | ENT_SUBSTITUTE) . '</td>';
        }
        $html .= '</tr>';
    }

    $html .= '</table>';

    // Построение пагинации
    if ($totalPages > 1) {
        $html .= '<div class="pagination">';
        for ($i = 1; $i <= $totalPages; $i++) {
            $class = 'pagination__link' . ($i === $page ? ' pagination__link--active' : '');
            $html .= sprintf(
                '<a class="%s" href="?action=view&sort=%s&page=%d">%d</a>',
                $class,
                htmlspecialchars($sort, ENT_QUOTES | ENT_SUBSTITUTE),
                $i,
                $i
            );
        }
        $html .= '</div>';
    }

    return $html;
}
