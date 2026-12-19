<?php
return [
    'site-title' => 'OtterNovaMart',
    // the accessible names of the layout's own controls
    'a11y'       => [
        'skip-to-content' => 'メインコンテンツへスキップ',
        'scroll-top'      => 'ページの先頭へ戻る',
        'menu'            => 'メニュー',
    ],
    'page'       => [
        'home'             => 'ホーム',
        'search'           => '検索結果',
        'terms-of-service' => '利用規約',
        'privacy-policy'   => 'プライバシーポリシー',
        'not-found'        => 'ページが見つかりません',
    ],
    // the "page not found" page (Home::notFound())
    'not-found'  => [
        'heading' => 'お探しのページが見つかりません',
        'text'    => 'アドレスが間違っているか、ページが移動または削除された可能性があります。',
        'home'    => 'ホームへ戻る',
        'search'  => 'ショップを探す',
    ],
    // the search for shops (Home::searchResults()) and the header's search box
    'search'     => [
        'submit'       => '検索',
        'label'        => 'ショップを検索',
        'placeholder'  => 'ショップ名や内容で検索…',
        'title-for'    => '「{0}」の検索結果',
        'prompt'       => 'ショップを検索',
        'prompt-help'  => 'ショップ名や、探しているもの（例：「タイ古式マッサージ」）を入力してください。',
        'none'         => '「{0}」に一致するショップはありません',
        'none-help'    => '言葉を減らすか、同じ意味の別の言葉で試してください。',
        'failed'       => '現在、検索を利用できません。しばらくしてからもう一度お試しください。',
        'count'        => '{0}件のショップ',
        'reviews'      => '（{0}件のレビュー）',
        'adults-only'  => '成人向け',
        'pages'        => '検索結果のページ',
        'previous'     => '前のページ',
        'next'         => '次のページ',
    ],
    // OtterNovaMart's own home page (Home::index())
    'home'       => [
        // the default <meta> description and keywords of the mart's own pages (Home::defaultMeta())
        'meta-description' => 'OtterNovaMart (OtterNova Marketplace) では、OtterNova の個人店での商品の購入、予約、クラス・ツアー・イベントへの参加申し込みができます。',
        'meta-keywords'    => 'OtterNovaMart, OtterNova, マーケットプレイス, オンラインショッピング, オンライン予約, 予約, クラス, ツアー, イベント, 個人店',
        // what each picture shows, for screen readers
        'alt'              => [
            'city'      => '高層のガラス張りビルに挟まれた街の通り',
            'booked'    => '自宅のソファで、ヨガクラスの予約確定画面が表示されたスマートフォンを見て笑顔になるお客様',
            'arrival'   => 'タイ式スパの受付でスマートフォンを見せながら「13時に予約しています」と伝えるお客様',
            'reception' => '日本語学校の受付で、リュックを背負った生徒に書類を手渡すスタッフ',
            'friends'   => 'カフェで一緒にノートパソコンを見る、カラフルなパーカー姿の友人二人',
            'team'      => '資料が広がる会議テーブル越しにハイタッチする同僚たち',
            'owners'    => 'れんが壁のオフィスに並んで立つ笑顔の六人',
        ],
        'hero'             => [
            'eyebrow'    => 'OtterNova のショップ',
            'title'      => '予約も、お買い物も、ひとつの場所で。',
            'lead'       => 'OtterNovaMart は、小さなお店が予約を受け付け、商品を販売する場所です。ショップごとに専用のページと価格があり、お届け方法もそれぞれ異なります。',
            'find-order' => '注文を探す',
            'for-owners' => '事業者の方へ',
        ],
        'stack'            => [
            'booking'   => '日時を予約',
            'easy'      => 'かんたん操作',
            'easy-note' => '予約・支払いをどこでも確認',
        ],
        'what'             => [
            'title'        => 'ショップでできること',
            'lead'         => '提供内容はショップごとに異なります。多くのショップでは次のいずれか、または複数を提供しています。',
            'products'     => [
                'title' => '商品を購入',
                'text'  => 'サイズや色を選んでカートに入れ、お会計へ。配送方法や受け取り場所はショップからご案内します。',
            ],
            'appointments' => [
                'title' => '予約をする',
                'text'  => 'ご希望の店舗・担当者の空き時間を確認して、予約できます。',
            ],
            'sessions'     => [
                'title' => 'セッションに参加',
                'text'  => 'クラス、ツアー、イベントは決まった日時に開催されます。日付を選び、満席になる前にお申し込みください。',
            ],
        ],
        'orders'           => [
            'title'   => '注文をお探しですか？',
            'lead'    => '注文はそれぞれ、注文したショップに属しています。確認はそのショップからお願いします。',
            'email'   => [
                'title' => '確認メールを開く',
                'text'  => '注文番号と、注文したショップへの直接リンクが記載されています。',
            ],
            'status'  => [
                'title' => '注文状況を確認',
                'text'  => 'ショップのページ下部にある「注文状況の確認」を選び、注文番号とメールアドレスまたは電話番号を入力してください。',
            ],
            'history' => [
                'title' => 'そのショップでの注文をすべて見る',
                'text'  => '「注文履歴」を選んでメールアドレスを入力してください。そのショップでのすべての注文を表示できるリンクをメールでお送りします。',
            ],
            'help'    => [
                'title' => 'メールが見つかりませんか？',
                'text'  => 'まず迷惑メールやプロモーションのフォルダをご確認ください。それでも見つからない場合はショップにお問い合わせください。電話番号とメールアドレスは各ページの下部に記載されています。',
            ],
        ],
        'owners'           => [
            'title' => '事業者の方へ',
            'text'  => 'OtterNova でサービスや商品をオンラインに掲載しましょう。',
            'cta'   => '使い方を見る',
            'start' => '無料で始める',
        ],
    ],
];
