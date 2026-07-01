\mEj<?php exit; ?>a:6:{s:10:"last_error";s:0:"";s:10:"last_query";s:160:"
				SELECT id, code, scope, active, priority
				FROM wp_snippets
				WHERE scope IN ('global','single-use','front-end') AND active=1
				ORDER BY priority, id";s:11:"last_result";a:1:{i:0;O:8:"stdClass":5:{s:2:"id";s:1:"6";s:4:"code";s:1050:"add_action('wp_footer', function () {
?>
<script>
document.addEventListener("DOMContentLoaded", function () {

    let lastSpoken = "";
    let voiceEnabled = false;

    // Activación obligatoria por clic (política del navegador)
    document.body.addEventListener("click", function () {
        voiceEnabled = true;
        console.log("Voz activada");
    }, { once: true });

    document.body.addEventListener("mouseover", function (event) {
        if (!voiceEnabled) return;

        const element = event.target;

        let text =
            element.getAttribute("aria-label") ||
            element.innerText ||
            element.alt ||
            element.title;

        if (text && text.trim() !== "" && text !== lastSpoken) {
            lastSpoken = text;

            const speech = new SpeechSynthesisUtterance(text.trim());
            speech.lang = "es-ES";
            speech.rate = 1;

            window.speechSynthesis.cancel();
            window.speechSynthesis.speak(speech);
        }
    });
});
</script>
<?php
});
";s:5:"scope";s:6:"global";s:6:"active";s:1:"1";s:8:"priority";s:2:"10";}}s:8:"col_info";a:5:{i:0;O:8:"stdClass":13:{s:4:"name";s:2:"id";s:7:"orgname";s:2:"id";s:5:"table";s:11:"wp_snippets";s:8:"orgtable";s:11:"wp_snippets";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:20;s:9:"charsetnr";i:63;s:5:"flags";i:49667;s:4:"type";i:8;s:8:"decimals";i:0;}i:1;O:8:"stdClass":13:{s:4:"name";s:4:"code";s:7:"orgname";s:4:"code";s:5:"table";s:11:"wp_snippets";s:8:"orgtable";s:11:"wp_snippets";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:4294967295;s:9:"charsetnr";i:246;s:5:"flags";i:4113;s:4:"type";i:252;s:8:"decimals";i:0;}i:2;O:8:"stdClass":13:{s:4:"name";s:5:"scope";s:7:"orgname";s:5:"scope";s:5:"table";s:11:"wp_snippets";s:8:"orgtable";s:11:"wp_snippets";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:60;s:9:"charsetnr";i:246;s:5:"flags";i:16393;s:4:"type";i:253;s:8:"decimals";i:0;}i:3;O:8:"stdClass":13:{s:4:"name";s:6:"active";s:7:"orgname";s:6:"active";s:5:"table";s:11:"wp_snippets";s:8:"orgtable";s:11:"wp_snippets";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:1;s:9:"charsetnr";i:63;s:5:"flags";i:49161;s:4:"type";i:1;s:8:"decimals";i:0;}i:4;O:8:"stdClass":13:{s:4:"name";s:8:"priority";s:7:"orgname";s:8:"priority";s:5:"table";s:11:"wp_snippets";s:8:"orgtable";s:11:"wp_snippets";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:6;s:9:"charsetnr";i:63;s:5:"flags";i:32769;s:4:"type";i:2;s:8:"decimals";i:0;}}s:8:"num_rows";i:1;s:10:"return_val";i:1;}