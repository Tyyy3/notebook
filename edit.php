<?php

function getEditPage(PDO $pdo): string
{
    // Получаем все записи для списка
    $stmt = $pdo->query('SELECT id, last_name, first_name FROM contacts ORDER BY last_name ASC, first_name ASC');
    $contacts = $stmt->fetchAll();

    if (!$contacts) {
        return '<p>Записей пока нет, редактировать нечего.</p>';
    }

    $message = '';
    $messageClass = '';

    // Определяем текущую запись
    $currentId = isset($_GET['id']) ? (int)$_GET['id'] : (int)$contacts[0]['id'];

    // Обработка отправки формы (обновление записи)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $currentId  = (int)($_POST['id'] ?? 0);
        $last_name   = trim($_POST['last_name']   ?? '');
        $first_name  = trim($_POST['first_name']  ?? '');
        $middle_name = trim($_POST['middle_name'] ?? '');
        $gender      = trim($_POST['gender']      ?? '');
        $birthdate   = trim($_POST['birthdate']   ?? '');
        $phone       = trim($_POST['phone']       ?? '');
        $address     = trim($_POST['address']     ?? '');
        $email       = trim($_POST['email']       ?? '');
        $comment     = trim($_POST['comment']     ?? '');

        try {
            $sql = "UPDATE contacts
                    SET last_name = :last_name,
                        first_name = :first_name,
                        middle_name = :middle_name,
                        gender = :gender,
                        birthdate = :birthdate,
                        phone = :phone,
                        address = :address,
                        email = :email,
                        comment = :comment
                    WHERE id = :id";

            $stmtUpd = $pdo->prepare($sql);
            $stmtUpd->execute([
                ':last_name'   => $last_name,
                ':first_name'  => $first_name,
                ':middle_name' => $middle_name,
                ':gender'      => $gender,
                ':birthdate'   => $birthdate ?: null,
                ':phone'       => $phone,
                ':address'     => $address,
                ':email'       => $email,
                ':comment'     => $comment,
                ':id'          => $currentId,
            ]);

            $message = 'Изменения сохранены';
            $messageClass = 'msg msg--success';
        } catch (PDOException $e) {
            $message = 'Ошибка: изменения не сохранены';
            $messageClass = 'msg msg--error';
        }
    }

    // Получаем данные текущей записи
    $stmt = $pdo->prepare('SELECT * FROM contacts WHERE id = :id');
    $stmt->execute([':id' => $currentId]);
    $current = $stmt->fetch();

    if (!$current) {
        $current = [
            'id'          => $contacts[0]['id'],
            'last_name'   => '',
            'first_name'  => '',
            'middle_name' => '',
            'gender'      => '',
            'birthdate'   => '',
            'phone'       => '',
            'address'     => '',
            'email'       => '',
            'comment'     => '',
        ];
    }

    // Список ссылок (фамилия + имя)
    $html = '<div class="list">';
    foreach ($contacts as $c) {
        $class = 'list__link';
        if ((int)$c['id'] === (int)$currentId) {
            $class .= ' list__link--active';
        }
        $html .= '<a class="' . $class . '" href="?action=edit&id=' . (int)$c['id'] . '">'
              . htmlspecialchars($c['last_name']) . ' '
              . htmlspecialchars($c['first_name'])
              . '</a>';
    }
    $html .= '</div>';

    if ($message !== '') {
        $html .= '<p class="' . $messageClass . '">' . htmlspecialchars($message) . '</p>';
    }

    // Форма редактирования
    $html .= '
    <form method="post" action="?action=edit&id=' . (int)$current['id'] . '" class="form">
        <input type="hidden" name="id" value="' . (int)$current['id'] . '">

        <div class="form__row">
            <label>Фамилия:<br>
                <input type="text" name="last_name" value="' . htmlspecialchars($current['last_name']) . '" required>
            </label>
        </div>

        <div class="form__row">
            <label>Имя:<br>
                <input type="text" name="first_name" value="' . htmlspecialchars($current['first_name']) . '" required>
            </label>
        </div>

        <div class="form__row">
            <label>Отчество:<br>
                <input type="text" name="middle_name" value="' . htmlspecialchars($current['middle_name']) . '">
            </label>
        </div>

        <div class="form__row">
            <span>Пол:</span><br>
            <label>
                <input type="radio" name="gender" value="М"
                    ' . ($current['gender'] === 'М' ? 'checked' : '') . '> М
            </label>
            <label style="margin-left: 10px;">
                <input type="radio" name="gender" value="Ж"
                    ' . ($current['gender'] === 'Ж' ? 'checked' : '') . '> Ж
            </label>
        </div>

        <div class="form__row">
            <label>Дата рождения:<br>
                <input type="date" name="birthdate" value="' . htmlspecialchars($current['birthdate']) . '">
            </label>
        </div>

        <div class="form__row">
            <label>Телефон:<br>
                <input type="text" name="phone" value="' . htmlspecialchars($current['phone']) . '">
            </label>
        </div>

        <div class="form__row">
            <label>Адрес:<br>
                <input type="text" name="address" value="' . htmlspecialchars($current['address']) . '">
            </label>
        </div>

        <div class="form__row">
            <label>E-mail:<br>
                <input type="email" name="email" value="' . htmlspecialchars($current['email']) . '">
            </label>
        </div>

        <div class="form__row">
            <label>Комментарий:<br>
                <textarea name="comment" rows="4">' . htmlspecialchars($current['comment']) . '</textarea>
            </label>
        </div>

        <div class="form__row">
            <button type="submit">Сохранить изменения</button>
        </div>
    </form>
    ';

    return $html;
}