<?php

return [
    'currency' => strtoupper((string) env('STOREFRONT_CURRENCY', 'EGP')),
    'delivery_fee' => (float) env('DELIVERY_FEE', 30.00),

    'home_hero_slides' => [
        [
            'image' => 'images/products/image9-960.webp',
            'srcset' => 'images/products/image9-960.webp 960w, images/products/image9-1324.webp 1324w',
            'alt' => 'Freshly baked pizza topped with herbs and vegetables',
            'eyebrow' => 'Fresh from our kitchen',
            'heading' => 'Good food.',
            'highlight' => 'Better days.',
            'description' => 'Freshly prepared favourites, generous flavours, and a little joy in every bite.',
            'tagline' => 'Made for sharing',
            'dish' => 'A table full of good things',
        ],
        [
            'image' => 'images/products/image8-960.webp',
            'srcset' => 'images/products/image8-960.webp 960w, images/products/image8-1440.webp 1440w',
            'alt' => 'Colourful fresh bowl with vegetables and greens',
            'eyebrow' => 'A little colour on your plate',
            'heading' => 'Fresh choices.',
            'highlight' => 'Happy cravings.',
            'description' => 'Find a bright, satisfying bite for the days when you want something different.',
            'tagline' => 'A fresh mood',
            'dish' => 'Colour in every bite',
        ],
        [
            'image' => 'images/products/image10-960.webp',
            'srcset' => 'images/products/image10-960.webp 960w, images/products/image10-1280.webp 1280w',
            'alt' => 'Raspberry dessert layered with cream and cake',
            'eyebrow' => 'Save room for a little joy',
            'heading' => 'Leave room.',
            'highlight' => 'For something sweet.',
            'description' => 'A sweet finish, a little treat, and one more reason to enjoy the moment.',
            'tagline' => 'The sweet finish',
            'dish' => 'Something lovely to finish',
        ],
    ],
];
