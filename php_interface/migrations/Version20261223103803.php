<?php

namespace Sprint\Migration;


class Version20261223103803 extends Version
{
    protected $author = 'admin';

    protected $description = 'Миграция веб-формы
Форма: [SIMPLE_FORM_1] Обратный звонок
Что переносится:
[-]Форма[/]
[-]Статусы[/]
[-]Поля формы[/]
Поля формы: Все';

    protected $moduleVersion = '6.0.6';

    /**
     * @throws Exceptions\HelperException
     * @return bool|void
     */
    public function up()
    {
        $helper = $this->getHelperManager();
        $formId = $helper->Form()->saveForm(array (
  'NAME' => 'Обратный звонок',
  'SID' => 'SIMPLE_FORM_1',
  'MAIL_EVENT_TYPE' => 'FORM_FILLING_SIMPLE_FORM_1',
  'arSITE' => 
  array (
    0 => 's1',
  ),
  'arMENU' => 
  array (
    'en' => '',
    'ru' => 'Обратный звонок',
  ),
  'arGROUP' => 
  array (
  ),
  'arMAIL_TEMPLATE' => 
  array (
  ),
));
        $helper->Form()->saveStatuses($formId, array (
  0 => 
  array (
    'CSS' => 'statusgreen',
    'TITLE' => 'DEFAULT',
  ),
));
        $helper->Form()->saveFields($formId, array (
  0 => 
  array (
    'TITLE' => 'Имя',
    'TITLE_TYPE' => 'text',
    'SID' => 'SIMPLE_QUESTION_367',
    'REQUIRED' => 'Y',
    'FILTER_TITLE' => 'Имя',
    'RESULTS_TABLE_TITLE' => 'Имя',
    'ANSWERS' => 
    array (
      0 => 
      array (
        'FIELD_TYPE' => 'text',
      ),
    ),
    'VALIDATORS' => 
    array (
    ),
  ),
  1 => 
  array (
    'TITLE' => 'Телефон',
    'TITLE_TYPE' => 'text',
    'SID' => 'SIMPLE_QUESTION_382',
    'C_SORT' => '200',
    'REQUIRED' => 'Y',
    'FILTER_TITLE' => 'Телефон',
    'RESULTS_TABLE_TITLE' => 'Телефон',
    'ANSWERS' => 
    array (
      0 => 
      array (
        'FIELD_TYPE' => 'text',
      ),
    ),
    'VALIDATORS' => 
    array (
    ),
  ),
  2 => 
  array (
    'TITLE' => 'Комментарий',
    'TITLE_TYPE' => 'text',
    'SID' => 'SIMPLE_QUESTION_727',
    'C_SORT' => '400',
    'FILTER_TITLE' => 'Комментарий',
    'RESULTS_TABLE_TITLE' => 'Комментарий',
    'ANSWERS' => 
    array (
      0 => 
      array (
        'FIELD_TYPE' => 'textarea',
      ),
    ),
    'VALIDATORS' => 
    array (
    ),
  ),
  3 => 
  array (
    'TITLE' => 'Согласие на обработку персональных данных',
    'TITLE_TYPE' => 'text',
    'SID' => 'SIMPLE_QUESTION_837',
    'C_SORT' => '500',
    'REQUIRED' => 'Y',
    'FILTER_TITLE' => 'Согласие на обработку персональных данных',
    'RESULTS_TABLE_TITLE' => 'Согласие на обработку персональных данных',
    'ANSWERS' => 
    array (
      0 => 
      array (
        'FIELD_TYPE' => 'checkbox',
      ),
    ),
    'VALIDATORS' => 
    array (
    ),
  ),
));
    }
}

