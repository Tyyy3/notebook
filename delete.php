<?php

function getDeletePage(PDO $pdo): string
{
    $message = '';
    $messageClass = '';

    // Если пришёл id в GET — удаляем
    if (isset($_GET['id'])) {
        $id = (int)$_GET['id'];

        // Сначала достанем фамилию для сообщения
        $stmt = $pdo->prepare('SELECT last_name FROM contacts WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        if ($row) {
            $lastName = $row['last_name'];

            try {
                $del = $pdo->prepare('DELETE FROM contacts WHERE id = :id');
                $del->execute([':id' => $id]);

                $message = 'Запись с фамилией ' . $lastName . ' удалена';
                $messageClass = 'msg msg--success';
            } catch (PDOException $e) {
                $message = 'Ошибка: запись не удалена';
                $messageClass = 'msg msg--error';
            }
        } else {
            $message = 'Запись не найдена';
            $messageClass = 'msg msg--error';
        }
    }

    // Получаем оставшиеся записи
    $stmt = $pdo->query('SELECT id, last_name, first_name, middle_name FROM contacts ORDER BY last_name ASC, first_name ASC');
    $contacts = $stmt->fetchAll();

    if ($message !== '') {
        $html = '<p class="' . $messageClass . '">' . htmlspecialchars($message) . '</p>';
    } else {
        $html = '';
    }

    if (!$contacts) {
        $html .= '<p>Записей больше нет.</p>';
        return $html;
    }

    $html .= '<div class="list">';
    foreach ($contacts as $c) {
        $fio = $c['last_name'] . ' ' .
               mb_substr($c['first_name'], 0, 1) . '.' .
               ($c['middle_name'] ? mb_substr($c['middle_name'], 0, 1) . '.' : '');

        $html .= '<a class="list__link" href="?action=delete&id=' . (int)$c['id'] . '">'
              . htmlspecialchars($fio)
              . '</a>';
    }
    $html .= '</div>';

    return $html;
}