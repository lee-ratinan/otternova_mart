<?php
return [
    'site-title' => 'OtterNovaMart',
    // the accessible names of the layout's own controls
    'a11y'       => [
        'skip-to-content' => '跳到主要內容',
        'scroll-top'      => '回到頂端',
        'menu'            => '選單',
    ],
    'page'       => [
        'home'             => '首頁',
        'search'           => '搜尋結果',
        'terms-of-service' => '服務條款',
        'privacy-policy'   => '隱私權政策',
        'not-found'        => '找不到頁面',
    ],
    // the "page not found" page (Home::notFound())
    'not-found'  => [
        'heading' => '找不到您要的頁面',
        'text'    => '網址可能輸入有誤，或該頁面已被移動或刪除。',
        'home'    => '返回首頁',
        'search'  => '搜尋商店',
    ],
    // the search for shops (Home::searchResults()) and the header's search box
    'search'     => [
        'submit'       => '搜尋',
        'label'        => '搜尋商店',
        'placeholder'  => '依名稱或提供的服務搜尋商店…',
        'title-for'    => '「{0}」的搜尋結果',
        'prompt'       => '搜尋商店',
        'prompt-help'  => '輸入商店名稱，或您要找的東西，例如「泰式按摩」。',
        'none'         => '找不到與「{0}」相符的商店',
        'none-help'    => '請試試更少的詞語，或意思相同的其他詞語。',
        'failed'       => '搜尋目前無法使用。請稍後再試。',
        'count'        => '找到 {0} 家商店',
        'reviews'      => '（{0} 則評價）',
        'adults-only'  => '僅限成人',
        'pages'        => '搜尋結果頁',
        'previous'     => '上一頁',
        'next'         => '下一頁',
    ],
    // OtterNovaMart's own home page (Home::index())
    'home'       => [
        // the default <meta> description and keywords of the mart's own pages (Home::defaultMeta())
        'meta-description' => '在 OtterNovaMart (OtterNova Marketplace)，您可以向 OtterNova 上的獨立商店購買商品、預約服務，以及報名課程、導覽和活動。',
        'meta-keywords'    => 'OtterNovaMart, OtterNova, 線上商城, 線上購物, 線上預約, 預約服務, 課程, 導覽, 活動, 獨立商店',
        // what each picture shows, for screen readers
        'alt'              => [
            'city'      => '高聳玻璃大樓之間的城市街道',
            'booked'    => '顧客坐在家中沙發上，笑著看手機上已確認的瑜伽課預約',
            'arrival'   => '顧客在泰式水療中心櫃檯出示手機，說：「你好，我預約了13:00！」',
            'reception' => '日語學校的櫃檯人員把文件遞給背著背包的學生',
            'friends'   => '兩位穿著彩色連帽上衣的朋友在咖啡廳一起看筆記型電腦',
            'team'      => '同事們在擺滿資料的會議桌上方擊掌',
            'owners'    => '六個人面帶笑容，並肩站在磚牆辦公室裡',
        ],
        'hero'             => [
            'eyebrow'    => 'OtterNova 上的商店',
            'title'      => '預約、訂位、購物，一站搞定。',
            'lead'       => 'OtterNovaMart 是小型商家接受預約和販售商品的地方。每家商店都有自己的頁面、自己的價格，以及自己的出貨方式。',
            'find-order' => '查詢我的訂單',
            'for-owners' => '您是商家嗎？',
        ],
        'stack'            => [
            'booking'   => '預約時段',
            'easy'      => '簡單易用',
            'easy-note' => '隨時隨地查看預約/付款',
        ],
        'what'             => [
            'title'        => '您可以在商店做什麼',
            'lead'         => '每家商店自行決定提供的內容，大多數提供以下一項或多項。',
            'products'     => [
                'title' => '購買商品',
                'text'  => '選擇尺寸或顏色，加入購物車後結帳。商店會告訴您出貨方式或取貨地點。',
            ],
            'appointments' => [
                'title' => '預約服務',
                'text'  => '查看您想去的門市、想指定的人員有哪些空檔，然後預約。',
            ],
            'sessions'     => [
                'title' => '報名課程活動',
                'text'  => '課程、導覽和活動都在固定時間舉行。選好日期，趁額滿前報名。',
            ],
        ],
        'orders'           => [
            'title'   => '在找訂單嗎？',
            'lead'    => '每筆訂單都屬於您下單的那家商店，所以要從那家商店查詢。',
            'email'   => [
                'title' => '打開您的確認信',
                'text'  => '信中有您的訂單編號，以及直接連到下單商店的連結。',
            ],
            'status'  => [
                'title' => '查詢訂單狀態',
                'text'  => '在商店頁面底部選擇「查詢訂單狀態」，輸入訂單編號以及您的電子郵件地址或電話號碼。',
            ],
            'history' => [
                'title' => '查看您在該商店的所有訂單',
                'text'  => '選擇「我的訂單紀錄」並輸入您的電子郵件地址。我們會寄給您一個連結，開啟您在該商店的所有訂單。',
            ],
            'help'    => [
                'title' => '找不到信件嗎？',
                'text'  => '請先查看垃圾郵件或促銷郵件資料夾。如果還是找不到，請聯絡商店：電話號碼和電子郵件地址都在每個頁面的底部。',
            ],
        ],
        'owners'           => [
            'title' => '您是商家嗎？',
            'text'  => '透過 OtterNova 將您的服務和商品放上網路。',
            'cta'   => '了解如何運作',
            'start' => '免費開始',
        ],
    ],
];
