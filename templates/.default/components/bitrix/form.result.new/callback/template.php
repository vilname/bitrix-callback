<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Page\Asset;

Asset::getInstance()->addString('<script src="/local/assets/vue-app/callback-form.js" defer></script>');
?>
<div id="callback-form-root"
     data-form='<?= htmlspecialcharsbx(\Bitrix\Main\Web\Json::encode($arResult["VUE_FORM"])) ?>'>
</div>