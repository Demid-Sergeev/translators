1. Формулировка задачи:
- Добавить поле в таблицу переводчиков, в котором отображать тип занятости переводчика. Т.к. нет возможности уточнить, то предполагаю, что есть только два варинта - полная и частичная занятость. Т.о. можно добавить поле is_part_time, которое можно будет выставлять значения 0/1.

2. Разворачивание проекта:
   composer create-project --prefer-dist yiisoft/yii2-app-advanced translators-test
   https://www.yiiframework.com/extension/yiisoft/yii2-app-advanced/doc/guide/2.0/en/start-installation - докер

3.1. yii migrate/create create_translator_table + seeder в этой же миграции: console/migrations/m260202_162707_create_translator_table.php

3.2. create/update translator в соответсвующих action в TranslatorsController.php (backend/controllers/TranslatorsController.php)

3.3 для поиска добавлена модель TranslatorSearch.php (backend/models/TranslatorSearch.php) в которой и происходит поиск

3.4 к сожалению с Vue я так нормально и не разобрался, жалкие потуги сделать что-то на нём есть вот здесь - backend/views/js, сделал простые вью для отображения, добавления и редактирования переводчиков - backend/views/translators

3.5 модуль добавлен вот здесь - backend/module/api, а на странице со списком переводчиков показаны две кнопки для вызова ендпоинтов этого апи

3.6 обычно я использую визуальный интерфейс GitAhead для контроля что именно и как было изменено в репозитории, если же очень нужно сделать именно в командной строке, то есть команды git add . или git add <file_name> для добаления всех или отдельных файлов, а так же git commit -m для коммита файлов с добавлением комментария

3.7 обычно тоже делаю через GitAhead, но в командной строке это можно сделать через git push <remote_branch_name> 
