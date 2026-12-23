<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Resume Generator</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            padding: 40px;
        }

        form {
            max-width: 400px;
            background: #f8f9fa;
            padding: 30px;
            border-radius: 8px;
        }

        form .row {
            margin-top: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }

        select, input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <form method="POST" target="_blank">
        <div class="row">
            <label for="position">Position:</label>
            <select id="position" name="position">
                <?php foreach ($positions as $key => $label): ?>
                    <option value="<?= $key ?>"><?= $label ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="row">
            <label for="lang">Language:</label>
            <select id="lang" name="lang">
                <?php foreach ($languages as $code => $language): ?>
                    <option value="<?= $code ?>"><?= $language ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="row">
            <label for="title">Job Title:</label>
            <select id="title" name="title">
                <?php foreach ($titles as $title): ?>
                    <option><?= $title ?></option>
                <?php endforeach ?>
            </select>
            <input type="text" id="custom-title" name="custom-title" placeholder="Custom job title" />
        </div>
        <div class="row">
            <input type="submit" value="Submit">
        </div>
    </form>
</body>
</html>
