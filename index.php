<?php
date_default_timezone_set('Europe/Moscow');

$layout = $_GET['html_type'] ?? '';
if ($layout !== 'TABLE' && $layout !== 'DIV') {
    $layout = '';
}

$content = $_GET['content'] ?? '';
if (!in_array($content, ['2', '3', '4', '5', '6', '7', '8', '9'], true)) {
    $content = '';
}

$columns = $content === '' ? range(2, 9) : [(int) $content];
$contentSuffix = $content === '' ? '' : '&amp;content=' . $content;
$layoutSuffix = $layout === '' ? '' : '&amp;html_type=' . $layout;
$allLink = $layout === '' ? 'index.php' : '?html_type=' . $layout;

function numberLink($number) {
    if ($number >= 2 && $number <= 9) {
        return '<a href="?content=' . $number . '">' . $number . '</a>';
    }
    return $number;
}

function showColumn($number) {
    for ($multiplier = 2; $multiplier <= 9; $multiplier++) {
        echo '<div>' . numberLink($number) . ' × ' . numberLink($multiplier) . ' = '
            . numberLink($number * $multiplier) . '</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ЛР11 — Таблица умножения</title>
    <style>
        body { max-width: 1000px; margin: 24px auto; padding: 0 16px; font-family: sans-serif; }
        a { color: #234f8c; }
        nav a { display: inline-block; padding: 6px 10px; }
        nav .selected { background: #e4ecf7; font-weight: bold; }
        main { display: flex; gap: 16px; margin: 20px 0; }
        .numbers a { display: block; }
        .examples { overflow-x: auto; }
        table { border-spacing: 0; }
        .blocks { display: flex; gap: 8px; }
        .blocks .column { display: flex; flex-direction: column; gap: 8px; }
        .blocks .column div { padding: 2px 8px; border: 1px solid #999; }
        .column { white-space: nowrap; line-height: 1.6; }
        td.column { padding: 0; border: 1px solid #999; border-left: 0; }
        td.column:first-child { border-left: 1px solid #999; }
        td.column div { padding: 2px 8px; }
        td.column div + div { border-top: 1px solid #999; }
        .large { font-size: 24px; }
        footer { padding-top: 12px; border-top: 1px solid #999; }
    </style>
</head>
<body>
    <header>
        <h1>Таблица умножения</h1>
        <nav aria-label="Тип верстки">
            <a href="?html_type=TABLE<?= $contentSuffix ?>" class="<?= $layout === 'TABLE' ? 'selected' : '' ?>">Табличная верстка</a>
            <a href="?html_type=DIV<?= $contentSuffix ?>" class="<?= $layout === 'DIV' ? 'selected' : '' ?>">Блочная верстка</a>
        </nav>
    </header>

    <main>
        <nav class="numbers" aria-label="Содержание таблицы">
            <a href="<?= $allLink ?>" class="<?= $content === '' ? 'selected' : '' ?>">Всё</a>
            <?php for ($number = 2; $number <= 9; $number++) { ?>
                <a href="?content=<?= $number ?><?= $layoutSuffix ?>" class="<?= $content === (string) $number ? 'selected' : '' ?>"><?= $number ?></a>
            <?php } ?>
        </nav>

        <div class="examples <?= $content === '' ? '' : 'large' ?>">
            <?php if ($layout === 'DIV') { ?>
                <div class="blocks">
                    <?php foreach ($columns as $number) { ?>
                        <div class="column"><?php showColumn($number); ?></div>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <table>
                    <tr>
                        <?php foreach ($columns as $number) { ?>
                            <td class="column"><?php showColumn($number); ?></td>
                        <?php } ?>
                    </tr>
                </table>
            <?php } ?>
        </div>
    </main>

    <footer>
        <?= $layout === 'DIV' ? 'Блочная верстка' : 'Табличная верстка' ?>.
        <?= $content === '' ? 'Вся таблица умножения' : 'Таблица умножения на ' . $content ?>.
        <?= date('d.m.Y H:i:s') ?>
    </footer>
</body>
</html>
