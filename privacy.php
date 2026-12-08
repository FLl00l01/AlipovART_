<?php $cfg = require __DIR__.'/config.php'; $c=$cfg['contacts']; $l=$cfg['legal']; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Политика обработки персональных данных — AlipovART</title>
<link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@600;800&family=Manrope:wght@400;700&display=swap" rel="stylesheet">
<style>
body{background:#070709;color:#e9e9f0;font-family:'Manrope',sans-serif;
    line-height:1.7;margin:0;padding:60px 22px}
.wrap{max-width:860px;margin:0 auto}
h1{font-family:'Unbounded',sans-serif;font-size:clamp(24px,4vw,38px);
    background:linear-gradient(110deg,#23e3ff,#7d5cff,#ff49d2);
    -webkit-background-clip:text;background-clip:text;color:transparent;margin-bottom:8px}
h2{font-family:'Unbounded',sans-serif;font-size:20px;margin:36px 0 10px;color:#fff}
p,li{color:#a9a9ba;margin-bottom:10px}
a{color:#23e3ff}
.back{display:inline-block;margin-bottom:34px;color:#23e3ff;font-weight:700}
.upd{color:#6b6b80;font-size:14px;margin-bottom:30px}
</style>
</head>
<body>
<div class="wrap">
<a class="back" href="index.php">← Вернуться на сайт</a>
<h1>Политика в отношении обработки персональных данных</h1>
<p class="upd">Редакция от <?=date('d.m.Y')?>. <?=htmlspecialchars($l['org'])?>, <?=htmlspecialchars($l['inn'])?>.</p>

<h2>1. Общие положения</h2>
<p>Настоящая Политика определяет порядок обработки и защиты персональных данных
пользователей сайта и разработана в соответствии с Федеральным законом
от 27.07.2006 №152-ФЗ «О персональных данных». Оператор: <?=htmlspecialchars($l['org'])?>
(<?=htmlspecialchars($l['inn'])?>, <?=htmlspecialchars($l['ogrn'])?>).</p>

<h2>2. Какие данные обрабатываются</h2>
<p>Имя, номер телефона, адрес электронной почты и текст сообщения, которые
пользователь добровольно указывает в форме обратной связи, а также технические
данные (cookie, IP-адрес, данные систем веб-аналитики).</p>

<h2>3. Цели обработки</h2>
<p>Обработка обращений и заявок, обратная связь, заключение и исполнение договоров,
улучшение работы сайта и качества услуг.</p>

<h2>4. Правовые основания</h2>
<p>Согласие субъекта персональных данных, выраженное путём проставления отметки
в форме на сайте, а также договоры, заключаемые с оператором.</p>

<h2>5. Условия обработки и защита</h2>
<p>Оператор не передаёт персональные данные третьим лицам без согласия субъекта,
за исключением случаев, предусмотренных законодательством РФ. Оператор принимает
необходимые организационные и технические меры для защиты данных.</p>

<h2>6. Cookie</h2>
<p>Сайт использует файлы cookie для корректной работы и анализа посещаемости.
Пользователь может отключить cookie в настройках браузера.</p>

<h2>7. Права субъекта персональных данных</h2>
<p>Пользователь вправе запросить информацию об обработке своих данных, потребовать
их уточнения, блокирования или удаления, а также отозвать согласие, направив
обращение на <a href="mailto:<?=htmlspecialchars($c['email'])?>"><?=htmlspecialchars($c['email'])?></a>.</p>

<h2>8. Контакты</h2>
<p>По вопросам обработки персональных данных:
тел. <a href="tel:<?=htmlspecialchars($c['phone_raw'])?>"><?=htmlspecialchars($c['phone_display'])?></a>,
e-mail <a href="mailto:<?=htmlspecialchars($c['email'])?>"><?=htmlspecialchars($c['email'])?></a>.</p>

<p style="margin-top:40px;color:#6b6b80;font-size:13px">
Шаблон документа. Перед публикацией проверьте и при необходимости адаптируйте
текст у юриста под вашу деятельность.</p>
</div>
</body>
</html>
