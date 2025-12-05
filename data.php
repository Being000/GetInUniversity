<?php
// data.php — "мини-база" данных (потом можно заменить на MySQL)
//
// Как добавить 3D/360° панораму:
// 1) В Google Maps откройте нужный ВУЗ → перейдите в Street View.
// 2) Поделиться → Встроить карту → скопируйте iframe.
// 3) Из iframe возьмите значение src и вставьте в поле streetview_src ниже.

$universities = [
  "kbtu" => [
    "short" => "KBTU",
    "name" => "Kazakhstan-British Technical University",
    "city" => "Алматы",
    "tagline" => "Инженерия, технологии, бизнес",
    "logo" => "K",
    "website" => "https://kbtu.edu.kz",
    "description" => "Университет с сильным техническим и технологическим профилем. Подходит абитуриентам, ориентированным на инженерные и IT-направления.",
    "programs" => ["Компьютерные науки", "Нефтегазовое дело", "Финансы"],
    "admission" => ["Проверьте актуальные требования на сайте", "Уточните профильные предметы", "Сравните гранты и стоимость"],
    "streetview_src" => "https://www.google.com/maps/embed?pb=!4v1764931753575!6m8!1m7!1sCAoSFkNJSE0wb2dLRUlDQWdJQ184TC1VVGc.!2m2!1d43.25510183371777!2d76.94321880092583!3f358.4488093373263!4f28.443555900198092!5f0.7820865974627469",
  ],
  "aitu" => [
    "short" => "AITU",
    "name" => "Astana IT University",
    "city" => "Астана",
    "tagline" => "Практико-ориентированное IT-образование",
    "logo" => "A",
    "website" => "https://astanait.edu.kz",
    "description" => "Современный IT-университет с акцентом на проектную работу и прикладные навыки.",
    "programs" => ["Software Engineering", "Data Science", "Cybersecurity"],
    "admission" => ["Уточните формат вступительных испытаний", "Проверьте сроки приема", "Оцените возможности стажировок"],
    "streetview_src" => "https://www.google.com/maps/embed?pb=!4v1764931904929!6m8!1m7!1sCAoSFkNJSE0wb2dLRUlDQWdJQ1JrOWFDUHc.!2m2!1d51.09084922293995!2d71.41832290565668!3f48.953010090589586!4f-0.18736827145285417!5f0.7820865974627469",
  ],
  "nu" => [
    "short" => "NU",
    "name" => "Nazarbayev University",
    "city" => "Астана",
    "tagline" => "Исследования и международные стандарты",
    "logo" => "N",
    "website" => "https://nu.edu.kz",
    "description" => "Исследовательский университет с широким спектром школ и программ. Подходит тем, кто хочет сильную академическую среду.",
    "programs" => ["Engineering", "Natural Sciences", "Public Policy"],
    "admission" => ["Уточните языковые требования", "Изучите систему грантов", "Проверьте дедлайны подачи"],
    "streetview_src" => "https://www.google.com/maps/embed?pb=!4v1764931807477!6m8!1m7!1sCAoSF0NJSE0wb2dLRUlDQWdJQzZxZVdLd3dF!2m2!1d51.09043727532038!2d71.39852179181351!3f326.1539437773675!4f8.45931322563257!5f0.7820865974627469",
  ],
  "muit" => [
    "short" => "MUIT",
    "name" => "MUIT / цифровые и междисциплинарные направления",
    "city" => "Алматы",
    "tagline" => "IT и междисциплинарные треки",
    "logo" => "M",
    "website" => "https://mnu.kz",
    "description" => "Университет с развивающимися цифровыми и междисциплинарными программами.",
    "programs" => ["Information Systems", "IT Management", "Digital направления"],
    "admission" => ["Сравните учебные планы", "Уточните проходные требования", "Проверьте форматы обучения"],
    "streetview_src" => "https://www.google.com/maps/embed?pb=!4v1764931619975!6m8!1m7!1sBDstMODAkqKSl0Vmby1KDQ!2m2!1d43.2354777031112!2d76.90959933728084!3f156.31104745955344!4f18.57683460296336!5f0.7820865974627469",
  ],
  "atu" => [
    "short" => "ATU",
    "name" => "Almaty Technological University",
    "city" => "Алматы",
    "tagline" => "Технологии и прикладные направления",
    "logo" => "T",
    "website" => "https://atu.edu.kz",
    "description" => "Технологический профиль с прикладной подготовкой и лабораторной базой.",
    "programs" => ["Food Technology", "Biotechnology", "Engineering"],
    "admission" => ["Уточните профильные предметы", "Сравните стоимость/гранты", "Проверьте наличие практик"],
    "streetview_src" => "https://www.google.com/maps/embed?pb=!4v1764931557634!6m8!1m7!1stukGJ2-_lPFJIpyhoCq90w!2m2!1d43.25345961356209!2d76.92630166883467!3f148.69348101994922!4f15.003089427442461!5f0.7820865974627469",
  ],
  "kimep" => [
    "short" => "KIMEP",
    "name" => "KIMEP University",
    "city" => "Алматы",
    "tagline" => "Бизнес, экономика и социальные науки",
    "logo" => "K",
    "website" => "https://kimep.kz",
    "description" => "Один из наиболее известных университетов с выраженным бизнес-профилем и англоязычной средой.",
    "programs" => ["Business Administration", "Economics", "International Relations"],
    "admission" => ["Проверьте языковые требования", "Уточните стоимость и гранты", "Оцените карьерные сервисы"],
    "streetview_src" => "https://www.google.com/maps/embed?pb=!4v1764929308657!6m8!1m7!1sCAoSFkNJSE0wb2dLRUlDQWdJQ0N5dGJWR0E.!2m2!1d43.24177538649503!2d76.9548916924701!3f23.06101083265372!4f-0.1121325497612986!5f0.7820865974627469",
  ],
];