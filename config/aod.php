<?php

return [

    'intro_video_id' => env('INTRO_VIDEO_ID', 'lJxoKZgCmvc'),
    'hero_video_id' => env('HERO_VIDEO_ID', 'fEVGn3eRABI'),
    'foundations_era_video_id' => env('HISTORY_FOUNDATIONS_ERA_VIDEO_ID', 'KN6yvG9aJsg'),
    'modern_era_video_id' => env('HISTORY_MODERN_ERA_VIDEO_ID', 'XHgfL_Av_r4'),

    /**
     * Seasonal touches, by month-day (a range may wrap the new year). Effects:
     * snow, embers (particles over the hero) and hat (a Santa hat on the hero's mark).
     */
    'seasons' => [
        ['id' => 'winter', 'start' => '11-28', 'end' => '01-05', 'effects' => ['snow', 'hat']],
        ['id' => 'halloween', 'start' => '10-20', 'end' => '10-31', 'effects' => ['embers']],
    ],

    'merch' => [
        'store_url' => 'https://exclaim.gg/store/AODMerch',
        'image_base_url' => 'https://exclaim.gg/design-preview/',
        'image_suffix' => '.ps-front.pw-384.webp',
        'items' => [
            ['type' => 'snapback', 'name' => 'Richardson Snapback', 'slug' => '8h8ize8j', 'image_id' => 'v9e4tnmz3va4vfye'],
            ['type' => 'trucker-cap', 'name' => 'Pacific Trucker Cap', 'slug' => 'yqfom38t', 'image_id' => '30uj5bp3m6ueft7s'],
            ['type' => 'beanie', 'name' => 'Fleece-Lined Knit Cap', 'slug' => 'x6mxzhq9', 'image_id' => 'vmg735u5adcgp3zv'],
            ['type' => 'christmas-hoodie', 'name' => 'Christmas Hoodie', 'slug' => 'b44boc0u', 'image_id' => 'culkvl4p4pil6j9l'],
            ['type' => 'nike-pullover-hoodie', 'name' => 'Nike Club Fleece Pullover Hoodie', 'slug' => 'tiif16wd', 'image_id' => 'ypb6lg43if4zzwdz'],
            ['type' => 'nike-zip-hoodie', 'name' => 'Nike Club Fleece Full-Zip Hoodie', 'slug' => '90qgzsw5', 'image_id' => 'fwt961uj7lgevd6q'],
            ['type' => 'carhartt-hoodie', 'name' => 'Carhartt Hoodie', 'slug' => 'uz0zlglj', 'image_id' => 'bt2s8kkk6eg2f8jd'],
            ['type' => 'carhartt-quarter-zip', 'name' => 'Carhartt 1/4-Zip Sweatshirt (Black)', 'slug' => 'rnypwhs6', 'image_id' => 'orl5lxtff317xbwj'],
            ['type' => 'carhartt-quarter-zip', 'name' => 'Carhartt 1/4-Zip Sweatshirt (Grey)', 'slug' => '28jsgngv', 'image_id' => '26g27ofq4c4cyxtj'],
            ['type' => 'dual-collar-jersey', 'name' => 'Dual Collar Esports Jersey (Stars and Stripes)', 'slug' => 'odvg8pbs', 'image_id' => 'xnq2q4bw6mni0hn1'],
            ['type' => 'dual-collar-jersey', 'name' => 'Dual Collar Esports Jersey (Red Sleeves)', 'slug' => 's9und22x', 'image_id' => 'fpcr04vr4lg4ek5y'],
            ['type' => 'crew-neck-jersey', 'name' => 'Crew Neck Esports Jersey (Red Stripes)', 'slug' => 'xumadmka', 'image_id' => 'zb6e2uchrwwvkb08'],
            ['type' => 'crew-neck-jersey', 'name' => 'Crew Neck Esports Jersey (Digital Camo)', 'slug' => 'llqjhfld', 'image_id' => 's8wx13ady633hwmo'],
            ['type' => 'vanguard-jersey', 'name' => 'Men\'s Vanguard Esports Jersey', 'slug' => 'xkmpjwrj', 'image_id' => 'o4hdu3ca1v74i1az'],
            ['type' => 'catalyst-jersey', 'name' => 'Women\'s Catalyst Esports Jersey', 'slug' => '5avfjj0r', 'image_id' => 'er07qzh8r9puflvm'],
            ['type' => 'tee', 'name' => 'Nike Team rLegend Tee', 'slug' => 'bsbap0bs', 'image_id' => 'ujdiowaibuto367r'],
            ['type' => 'tank-top', 'name' => 'Women\'s Tank Top', 'slug' => 'tjax7emq', 'image_id' => 'ot1ut94ljpwqkfp5'],
            ['type' => 'polo', 'name' => 'Nike Polo', 'slug' => 'oakktu0x', 'image_id' => 'zw88py0kses2xo5k'],
            ['type' => 'fleece-pants', 'name' => 'Sport-Tek Fleece Pants', 'slug' => 'xemw0dre', 'image_id' => 'ms0ougij88dercor'],
            ['type' => 'jogger', 'name' => 'Port & Company Fleece Jogger', 'slug' => '047mhpfh', 'image_id' => '3xvbjcrbxx3tlqra'],
            ['type' => 'xxl-mouse-pad', 'name' => 'XXL Gaming Mouse Pad (Mushroom Cloud)', 'slug' => 'wlieyyh0', 'image_id' => 'tkq7j82lgsdhz4q1'],
            ['type' => 'xxl-mouse-pad', 'name' => 'XXL Gaming Mouse Pad (Country X)', 'slug' => 'y48rdg0y', 'image_id' => 'jpqg7p9eubjqmz1z'],
            ['type' => 'xxl-mouse-pad', 'name' => 'XXL Gaming Mouse Pad (Camo)', 'slug' => 'c3kij9sh', 'image_id' => 'vton8oin8skwx38k'],
            ['type' => 'xxl-mouse-pad', 'name' => 'XXL Gaming Mouse Pad (Hexagon)', 'slug' => 'fyrjnnlc', 'image_id' => 'w0g3iy3fp4vlzimw'],
            ['type' => 'xxl-mouse-pad', 'name' => 'XXL Gaming Mouse Pad (Shattered)', 'slug' => 'bksx4de2', 'image_id' => 'qbjluqks1r1peumh'],
            ['type' => 'xl-mouse-pad', 'name' => 'XL Gaming Mouse Pad', 'slug' => 'cab3mp8b', 'image_id' => 'jeiwngkq7gil1527'],
            ['type' => 'playmat', 'name' => 'Gaming Playmat (Hexagon)', 'slug' => '0bfk88ot', 'image_id' => '0ogdte43jdol1zwx'],
            ['type' => 'playmat', 'name' => 'Gaming Playmat (Topographic)', 'slug' => 'pxg2b2hv', 'image_id' => 'iv1qy3n7ppxac0xa'],
            ['type' => 'playmat', 'name' => 'Gaming Playmat (Sunset)', 'slug' => 'wxc20uys', 'image_id' => 'wu9loox60kyrqbp7'],
            ['type' => 'towel', 'name' => 'Sport Towel', 'slug' => 'fvkiemly', 'image_id' => 'wd11nz7p6p2zrogl'],
            ['type' => 'mug', 'name' => '15 oz Mug', 'slug' => '3pkex63t', 'image_id' => 'l2hk3sj30vm865uk'],
            ['type' => 'shot-glass', 'name' => 'Ceramic Shot Glass', 'slug' => 'e95v3y0n', 'image_id' => 'qrjziofw4f8yfczl'],
        ],
    ],
];
