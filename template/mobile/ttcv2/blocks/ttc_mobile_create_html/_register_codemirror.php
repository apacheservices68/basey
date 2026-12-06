<?php
use common\components\zyz\ZyzHelpers;
$assets = ZyzHelpers::publishAsset(Yii::getAlias('@template/mobile/ttc/blocks/ttc_mobile_create_html/assets'));
$layout_asset = isset($assets[1]) ? $assets[1] : '';
?>
<link rel="stylesheet" href="<?= $layout_asset;?>/lib/codemirror.css">
<link rel="stylesheet" href="<?= $layout_asset;?>/theme/xq-light.css">
<link rel="stylesheet" href="<?= $layout_asset;?>/addon/hint/show-hint.css">
<script src="<?= $layout_asset;?>/lib/codemirror.js"></script>
<script src="<?= $layout_asset;?>/addon/selection/active-line.js"></script>
<script src="<?= $layout_asset;?>/addon/display/placeholder.js"></script>
<script src="<?= $layout_asset;?>/addon/hint/show-hint.js"></script>
<script src="<?= $layout_asset;?>/addon/hint/xml-hint.js"></script>
<script src="<?= $layout_asset;?>/addon/hint/html-hint.js"></script>
<script src="<?= $layout_asset;?>/mode/xml/xml.js"></script>
<script src="<?= $layout_asset;?>/mode/javascript/javascript.js"></script>
<script src="<?= $layout_asset;?>/mode/css/css.js"></script>
<script src="<?= $layout_asset;?>/mode/htmlmixed/htmlmixed.js"></script>
<script src="<?= $layout_asset;?>/addon/edit/closetag.js"></script>
<script src="<?= $layout_asset;?>/addon/mode/overlay.js"></script>
<script src="<?= $layout_asset;?>/addon/fold/xml-fold.js"></script>
<script src="<?= $layout_asset;?>/addon/edit/matchtags.js"></script>
<style type="text/css">
    .CodeMirror {border: 1px solid #C0C0C0; height: 400px; margin-bottom: 9px;}
    .cm-mustache {color: #0ca;}
</style>
<script type="text/javascript">
    window.onload = function() {
        CodeMirror.defineMode("mustache", function(config, parserConfig) {
            var mustacheOverlay = {
                token: function(stream, state) {
                    var ch;
                    if (stream.match("{{")) {
                        while ((ch = stream.next()) != null)
                            if (ch == "}" && stream.next() == "}") {
                                stream.eat("}");
                                return "mustache";
                            }
                    }
                    while (stream.next() != null && !stream.match("{{", false)) {}
                    return null;
                }
            };
            return CodeMirror.overlayMode(CodeMirror.getMode(config, parserConfig.backdrop || "text/html"), mustacheOverlay);
        });
        var myCodeMirror = CodeMirror.fromTextArea(document.getElementById("<?= $textArea ?>"), {
            lineNumbers: true,
            styleActiveLine: true,
            theme: 'xq-light',
            mode: "mustache",
            extraKeys: {"Ctrl-Space": "autocomplete"},
            autoCloseTags: true,
            matchTags: {bothTags: true}
        });
    };
</script>