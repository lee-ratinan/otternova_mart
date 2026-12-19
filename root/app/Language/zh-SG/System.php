<?php
return [
    'site-title' => 'OtterNovaMart',
    // the accessible names of the layout's own controls
    'a11y'       => [
        'skip-to-content' => '跳到主要内容',
        'scroll-top'      => '返回顶部',
        'menu'            => '菜单',
    ],
    'page'       => [
        'home'             => '主页',
        'search'           => '搜索结果',
        'terms-of-service' => '服务条款',
        'privacy-policy'   => '隐私政策',
        'not-found'        => '找不到页面',
    ],
    // the "page not found" page (Home::notFound())
    'not-found'  => [
        'heading' => '找不到您要的页面',
        'text'    => '网址可能输入有误，或该页面已被移动或删除。',
        'home'    => '返回主页',
        'search'  => '搜索商店',
    ],
    // the search for shops (Home::searchResults()) and the header's search box
    'search'     => [
        'submit'       => '搜索',
        'label'        => '搜索商店',
        'placeholder'  => '按名称或提供的服务搜索商店…',
        'title-for'    => '“{0}”的搜索结果',
        'prompt'       => '搜索商店',
        'prompt-help'  => '输入商店名称，或您要找的东西，例如“泰式按摩”。',
        'none'         => '找不到与“{0}”相符的商店',
        'none-help'    => '请试试更少的词语，或意思相同的其他词语。',
        'failed'       => '搜索目前无法使用。请稍后再试。',
        'count'        => '找到 {0} 家商店',
        'reviews'      => '（{0} 条评价）',
        'adults-only'  => '仅限成人',
        'pages'        => '搜索结果页',
        'previous'     => '上一页',
        'next'         => '下一页',
    ],
    // OtterNovaMart's own home page (Home::index())
    'home'       => [
        // the default <meta> description and keywords of the mart's own pages (Home::defaultMeta())
        'meta-description' => '在 OtterNovaMart (OtterNova Marketplace)，您可以向 OtterNova 上的独立商店购买产品、预约服务，以及报名课程、导览和活动。',
        'meta-keywords'    => 'OtterNovaMart, OtterNova, 网上商城, 网上购物, 在线预约, 预约服务, 课程, 导览, 活动, 独立商店',
        // what each picture shows, for screen readers
        'alt'              => [
            'city'      => '高耸玻璃大楼之间的城市街道',
            'booked'    => '顾客坐在家中沙发上，笑着看手机上已确认的瑜伽课预约',
            'arrival'   => '顾客在泰式水疗中心前台出示手机，说：“你好，我预约了13:00！”',
            'reception' => '日语学校的前台人员把文件递给背着背包的学生',
            'friends'   => '两位穿着彩色连帽衫的朋友在咖啡馆一起看笔记本电脑',
            'team'      => '同事们在摆满资料的会议桌上方击掌',
            'owners'    => '六个人面带笑容，并肩站在砖墙办公室里',
        ],
        'hero'             => [
            'eyebrow'    => 'OtterNova 上的商店',
            'title'      => '预约、订位、购物，一站搞定。',
            'lead'       => 'OtterNovaMart 是小型商家接受预约和销售产品的地方。每家商店都有自己的页面、自己的价格，以及自己的送货方式。',
            'find-order' => '查找我的订单',
            'for-owners' => '您是商家吗？',
        ],
        'stack'            => [
            'booking'   => '预约时间',
            'easy'      => '简单易用',
            'easy-note' => '随时随地查看预约/付款',
        ],
        'what'             => [
            'title'        => '您可以在商店做什么',
            'lead'         => '每家商店自行决定提供的内容，大多数提供以下一项或多项。',
            'products'     => [
                'title' => '购买产品',
                'text'  => '选择尺码或颜色，加入购物车后结账。商店会告诉您送货方式或取货地点。',
            ],
            'appointments' => [
                'title' => '预约服务',
                'text'  => '查看您想去的分店、想指定的人员有哪些空档，然后预约。',
            ],
            'sessions'     => [
                'title' => '报名课程活动',
                'text'  => '课程、导览和活动都在固定时间举行。选好日期，趁满额前报名。',
            ],
        ],
        'orders'           => [
            'title'   => '在找订单吗？',
            'lead'    => '每张订单都属于您下单的那家商店，所以要通过那家商店查找。',
            'email'   => [
                'title' => '打开您的确认电邮',
                'text'  => '电邮里有您的订单号码，以及直接前往下单商店的链接。',
            ],
            'status'  => [
                'title' => '查看订单状态',
                'text'  => '在商店页面底部选择“查看订单状态”，输入订单号码以及您的电邮地址或电话号码。',
            ],
            'history' => [
                'title' => '查看您在该商店的所有订单',
                'text'  => '选择“我的订单记录”并输入您的电邮地址。我们会发送一个链接给您，打开您在该商店的所有订单。',
            ],
            'help'    => [
                'title' => '找不到电邮？',
                'text'  => '请先查看垃圾邮件或促销邮件文件夹。如果还是找不到，请联系商店：电话号码和电邮地址都在每个页面的底部。',
            ],
        ],
        'owners'           => [
            'title' => '您是商家吗？',
            'text'  => '通过 OtterNova 把您的服务和产品放上网。',
            'cta'   => '了解如何运作',
            'start' => '免费开始',
        ],
    ],
];
