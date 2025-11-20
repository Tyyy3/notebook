<?php

function getAddForm(PDO $pdo): string
{
    $message = '';
    $messageClass = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Собираем данные из формы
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
            $sql = "INSERT INTO contacts
                    (last_name, first_name, middle_name, gender, birthdate, phone, address, email, comment)
                    VALUES
                    (:last_name, :first_name, :middle_name, :gender, :birthdate, :phone, :address, :email, :comment)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':last_name'   => $last_name,
                ':first_name'  => $first_name,
                ':middle_name' => $middle_name,
                ':gender'      => $gender,
                ':birthdate'   => $birthdate ?: null,
                ':phone'       => $phone,
                ':address'     => $address,
                ':email'       => $email,
                ':comment'     => $comment,
            ]);

            $message = 'Запись добавлена';
            $messageClass = 'msg msg--success';

            // Можно очистить поля после успешного добавления
            $last_name = $first_name = $middle_name = $gender = $birthdate =
                $phone = $address = $email = $comment = '';

        } catch (PDOException $e) {
            $message = 'Ошибка: запись не добавлена';
            $messageClass = 'msg msg--error';
        }
    }

    // Берём значения из POST, если они есть (для повторного вывода формы)
    $last_name   = $last_name   ?? ($_POST['last_name']   ?? '');
    $first_name  = $first_name  ?? ($_POST['first_name']  ?? '');
    $middle_name = $middle_name ?? ($_POST['middle_name'] ?? '');
    $gender      = $gender      ?? ($_POST['gender']      ?? '');
    $birthdate   = $birthdate   ?? ($_POST['birthdate']   ?? '');
    $phone       = $phone       ?? ($_POST['phone']       ?? '');
    $address     = $address     ?? ($_POST['address']     ?? '');
    $email       = $email       ?? ($_POST['email']       ?? '');
    $comment     = $comment     ?? ($_POST['comment']     ?? '');

    // Формируем HTML
    $html = '';

    if ($message !== '') {
        $html .= '<p class="' . $messageClass . '">' . htmlspecialchars($message) . '</p>';
    }

    $html .= '
    <form method="post" action="?action=add" class="form">
        <div class="form__row">
            <label>Фамилия:<br>
                <input type="text" name="last_name" value="' . htmlspecialchars($last_name) . '" required>
            </label>
        </div>

        <div class="form__row">
            <label>Имя:<br>
                <input type="text" name="first_name" value="' . htmlspecialchars($first_name) . '" required>
            </label>
        </div>

        <div class="form__row">
            <label>Отчество:<br>
                <input type="text" name="middle_name" value="' . htmlspecialchars($middle_name) . '">
            </label>
        </div>

        <div class="form__row">
            <span>Пол:</span><br>
            <label>
                <input type="radio" name="gender" value="М"
                    ' . ($gender === 'М' ? 'checked' : '') . '> М
            </label>
            <label style="margin-left: 10px;">
                <input type="radio" name="gender" value="Ж"
                    ' . ($gender === 'Ж' ? 'checked' : '') . '> Ж
            </label>
        </div>

        <div class="form__row">
            <label>Дата рождения:<br>
                <input type="date" name="birthdate" value="' . htmlspecialchars($birthdate) . '">
            </label>
        </div>

        <div class="form__row">
            <label>Телефон:<br>
                <input type="text" name="phone" value="' . htmlspecialchars($phone) . '">
            </label>
        </div>

        <div class="form__row">
            <label>Адрес:<br>
                <input type="text" name="address" value="' . htmlspecialchars($address) . '">
            </label>
        </div>

        <div class="form__row">
            <label>E-mail:<br>
                <input type="email" name="email" value="' . htmlspecialchars($email) . '">
            </label>
        </div>

        <div class="form__row">
            <label>Комментарий:<br>
                <textarea name="comment" rows="4">' . htmlspecialchars($comment) . '</textarea>
            </label>
        </div>

        <div class="form__row">
            <button type="submit">Сохранить</button>
        </div>
    </form>';

    return $html;
}