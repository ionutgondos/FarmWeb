<?php

return [
    'connection' => env('BIZPHARMA_DB_CONNECTION', 'bizpharma'),

    'cache_ttl_seconds' => (int) env('BIZPHARMA_CACHE_TTL_SECONDS', 600),

    'schema' => env('BIZPHARMA_SCHEMA', 'dbo'),

    'tables' => [
        'document' => env('BIZPHARMA_DOCUMENT_TABLE', 'Document'),
        'bon' => env('BIZPHARMA_BON_TABLE', 'Bon'),
        'documentdetaliu' => env('BIZPHARMA_DOCUMENTDETALIU_TABLE', 'documentdetaliu'),
        'bonxplata' => env('BIZPHARMA_BONXPLATA_TABLE', 'BonXPlata'),
        'bonprodusXinfotreat' => env('BIZPHARMA_BONPRODUSXINFOTREAT_TABLE', 'BonProdusXInfoTreat'),
        'stoc' => env('BIZPHARMA_STOC_TABLE', 'Stoc'),
    ],

    'columns' => [
        'stoc' => [
            'location_id' => 'IdLocatie',
            'stock_id' => 'IdStoc',
            'document_detail_id' => 'IdDocumentDetaliu',
            'item_id' => 'IdArticol',
            'stock_type_id' => 'IdTipStoc',
            'supplier_id' => 'IdFurnizor',
            'expiry_date' => 'BBD',
            'lot' => 'Lot',
            'barcode' => 'CodBare',
            'purchase_price' => 'PretAchizitie',
            'supplier_list_price' => 'PretListaFurn',
            'retail_price' => 'PretAmanunt',
            'vat_percent' => 'ProcTVA',
            'markup_percent' => 'ProcAdaos',
            'whole_packs_quantity' => 'CantI',
            'partial_packs_quantity' => 'CantF',
            'package_units' => 'CantNrBuc',
            'cell_id' => 'IdCelula',
            'management_id' => 'IdGestiune',
            'entry_date' => 'DataIntrare',
            'location_entry_date' => 'DataIntrareLocatie',
            'chain_entry_date' => 'DataIntrareLant',
            'stock_info' => 'InfoStoc',
        ],
    ],

    'stock' => [
        'critical_quantity' => (int) env('BIZPHARMA_STOCK_CRITICAL_QUANTITY', 0),
        'expiring_days' => (int) env('BIZPHARMA_STOCK_EXPIRING_DAYS', 90),
    ],
];
