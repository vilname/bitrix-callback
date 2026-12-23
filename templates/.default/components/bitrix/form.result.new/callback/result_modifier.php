<?php

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

const PHONE_SID = 'SIMPLE_QUESTION_382';
$fields = [];

foreach ($arResult["QUESTIONS"] as $FIELD_SID => $arQuestion) {
    $struct = $arQuestion["STRUCTURE"][0] ?? [];
    $type   = $struct["FIELD_TYPE"] ?? "text";

    $map = [
        "text"     => "text",
        "textarea" => "textarea",
        "checkbox" => "checkbox",
    ];
    $vueType = $map[$type] ?? "text";

    $label = strip_tags($arQuestion["CAPTION"]);

    if (preg_match('/телефон|phone/i', $label) || $FIELD_SID === PHONE_SID) {
        $vueType = "tel";
    }

    $item = [
        "sid"         => $FIELD_SID,
        "inputName"        => $struct["FIELD_NAME"] ?? $FIELD_SID,
        "type"        => $vueType,
        "label"       => $label,
        "required"    => $arQuestion["REQUIRED"] === "Y",
        "placeholder" => "",
        "options"     => [],
        "error"       => $arResult["FORM_ERRORS"][$FIELD_SID] ?? null,
    ];

    foreach ($arQuestion["STRUCTURE"] as $opt) {
        if (!empty($opt["ANSWER_TEXT"])) {
            $item["options"][] = [
                "value" => $opt["ANSWER_VALUE"] ?? $opt["ID"],
                "text"  => $opt["ANSWER_TEXT"],
            ];
        }
    }

    $fields[] = $item;
}

$arResult["VUE_FORM"] = [
    "fields" => $fields,
    "formId" => (int)$arResult["arForm"]["ID"],
    "sid"    => $arResult["arForm"]["SID"],
    "submitUrl" => $APPLICATION->GetCurPage(),
    "sessid"    => bitrix_sessid(),
    "captcha"   => $arResult["isUseCaptcha"] === "Y",
];