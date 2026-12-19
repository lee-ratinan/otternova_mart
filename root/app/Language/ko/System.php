<?php
return [
    'site-title' => 'OtterNovaMart',
    // the accessible names of the layout's own controls
    'a11y'       => [
        'skip-to-content' => '본문으로 건너뛰기',
        'scroll-top'      => '맨 위로',
        'menu'            => '메뉴',
    ],
    'page'       => [
        'home'             => '홈',
        'search'           => '검색 결과',
        'terms-of-service' => '이용약관',
        'privacy-policy'   => '개인정보 처리방침',
        'not-found'        => '페이지를 찾을 수 없음',
    ],
    // the "page not found" page (Home::notFound())
    'not-found'  => [
        'heading' => '요청하신 페이지를 찾을 수 없습니다',
        'text'    => '주소가 잘못 입력되었거나, 페이지가 이동 또는 삭제되었을 수 있습니다.',
        'home'    => '홈으로 가기',
        'search'  => '상점 검색',
    ],
    // the search for shops (Home::searchResults()) and the header's search box
    'search'     => [
        'submit'       => '검색',
        'label'        => '상점 검색',
        'placeholder'  => '상점 이름이나 판매 품목으로 검색…',
        'title-for'    => '“{0}” 검색 결과',
        'prompt'       => '상점 검색',
        'prompt-help'  => '상점 이름이나 찾고 있는 것(예: “타이 마사지”)을 입력하세요.',
        'none'         => '“{0}”와(과) 일치하는 상점이 없습니다',
        'none-help'    => '단어 수를 줄이거나, 같은 뜻의 다른 단어로 검색해 보세요.',
        'failed'       => '지금은 검색을 사용할 수 없습니다. 잠시 후 다시 시도해 주세요.',
        'count'        => '상점 {0}곳',
        'reviews'      => '(리뷰 {0}개)',
        'adults-only'  => '성인 전용',
        'pages'        => '검색 결과 페이지',
        'previous'     => '이전 페이지',
        'next'         => '다음 페이지',
    ],
    // OtterNovaMart's own home page (Home::index())
    'home'       => [
        // the default <meta> description and keywords of the mart's own pages (Home::defaultMeta())
        'meta-description' => 'OtterNovaMart (OtterNova Marketplace)에서 OtterNova 개인 상점의 상품을 구매하고, 예약하고, 클래스, 투어, 이벤트에 참여하세요.',
        'meta-keywords'    => 'OtterNovaMart, OtterNova, 마켓플레이스, 온라인 쇼핑, 온라인 예약, 예약, 클래스, 투어, 이벤트, 개인 상점',
        // what each picture shows, for screen readers
        'alt'              => [
            'city'      => '높은 유리 건물 사이로 난 도시 거리',
            'booked'    => '집 소파에 앉아 요가 수업 예약이 확정된 휴대전화 화면을 보며 웃는 고객',
            'arrival'   => '태국식 스파 안내 데스크에서 휴대전화를 보여 주며 “안녕하세요, 13시에 예약했어요!”라고 말하는 고객',
            'reception' => '일본어 학교 안내 데스크에서 배낭을 멘 학생에게 서류를 건네는 직원',
            'friends'   => '카페에서 함께 노트북을 보는 알록달록한 후드티 차림의 두 친구',
            'team'      => '자료가 가득한 회의 테이블 위로 하이파이브를 하는 동료들',
            'owners'    => '벽돌 벽 사무실에 나란히 서서 웃고 있는 여섯 사람',
        ],
        'hero'             => [
            'eyebrow'    => 'OtterNova의 상점',
            'title'      => '예약부터 쇼핑까지, 한 곳에서.',
            'lead'       => 'OtterNovaMart는 작은 상점들이 예약을 받고 상품을 판매하는 곳입니다. 상점마다 전용 페이지와 가격이 있고, 배송 방법도 각각 다릅니다.',
            'find-order' => '주문 찾기',
            'for-owners' => '사업자이신가요?',
        ],
        'stack'            => [
            'booking'   => '시간 예약',
            'easy'      => '쉬운 사용',
            'easy-note' => '어디서나 예약/결제 확인',
        ],
        'what'             => [
            'title'        => '상점에서 할 수 있는 일',
            'lead'         => '상점마다 제공하는 것이 다릅니다. 대부분의 상점은 다음 중 하나 이상을 제공합니다.',
            'products'     => [
                'title' => '상품 구매',
                'text'  => '사이즈나 색상을 골라 장바구니에 담고 결제하세요. 배송 방법이나 수령 장소는 상점에서 안내합니다.',
            ],
            'appointments' => [
                'title' => '예약하기',
                'text'  => '원하는 지점과 담당자의 빈 시간을 확인하고 예약할 수 있습니다.',
            ],
            'sessions'     => [
                'title' => '세션 참여',
                'text'  => '클래스, 투어, 이벤트는 정해진 날짜와 시간에 진행됩니다. 날짜를 고르고 자리가 다 차기 전에 신청하세요.',
            ],
        ],
        'orders'           => [
            'title'   => '주문을 찾고 계신가요?',
            'lead'    => '각 주문은 주문한 상점에 속해 있습니다. 해당 상점에서 확인해 주세요.',
            'email'   => [
                'title' => '확인 이메일 열기',
                'text'  => '주문 번호와 주문한 상점으로 바로 가는 링크가 들어 있습니다.',
            ],
            'status'  => [
                'title' => '주문 상태 확인',
                'text'  => '상점 페이지 하단의 “주문 상태 확인”을 선택하고, 주문 번호와 이메일 주소 또는 전화번호를 입력하세요.',
            ],
            'history' => [
                'title' => '해당 상점의 모든 주문 보기',
                'text'  => '“주문 내역”을 선택하고 이메일 주소를 입력하세요. 그 상점의 모든 주문을 볼 수 있는 링크를 이메일로 보내 드립니다.',
            ],
            'help'    => [
                'title' => '이메일을 찾을 수 없나요?',
                'text'  => '먼저 스팸함이나 프로모션함을 확인해 보세요. 그래도 없다면 상점에 문의해 주세요. 전화번호와 이메일 주소는 각 페이지 하단에 있습니다.',
            ],
        ],
        'owners'           => [
            'title' => '사업자이신가요?',
            'text'  => 'OtterNova로 서비스와 상품을 온라인에 올리세요.',
            'cta'   => '이용 방법 보기',
            'start' => '무료로 시작하기',
        ],
    ],
];
