
<?php

// ==========================================
// TORQUEX CENTRALIZED PRODUCT CATALOGUE
// ==========================================

// Product categories

$productCategories = [
    "Engine Parts",
    "Braking Systems",
    "Suspension",
    "Wheels & Tyres",
    "Lighting",
    "Accessories"
];


// Function to create a product

function createProduct(
    $id,
    $name,
    $category,
    $brand,
    $price,
    $oldPrice,
    $image,
    $rating,
    $stock,
    $description,
    $specifications,
    $featured = false
) {
    return [
        "id" => $id,
        "name" => $name,
        "category" => $category,
        "brand" => $brand,
        "price" => $price,
        "old_price" => $oldPrice,
        "image" => "assets/images/products/" . $image,
        "rating" => $rating,
        "stock" => $stock,
        "description" => $description,
        "specifications" => $specifications,
        "featured" => $featured
    ];
}


// ==========================================
// ORIGINAL FEATURED PRODUCTS
// ==========================================

$products = [

    createProduct(
        1,
        "Performance Turbocharger",
        "Engine Parts",
        "TorqueX Performance",
        45000,
        55000,
        "turbocharger.jpg",
        4.8,
        12,
        "Performance turbocharger designed for compatible engine upgrade projects.",
        [
            "Type" => "Turbocharger",
            "Material" => "Metal Alloy",
            "Application" => "Performance Upgrade",
            "Installation" => "Professional Required"
        ],
        true
    ),

    createProduct(
        2,
        "Ceramic Brake Pads",
        "Braking Systems",
        "TorqueX Braking",
        8500,
        10000,
        "brake-pads.jpg",
        4.7,
        35,
        "Ceramic brake pads designed for compatible braking systems and everyday driving.",
        [
            "Material" => "Ceramic",
            "Type" => "Disc Brake Pads",
            "Package" => "One Axle Set",
            "Fitment" => "Vehicle Specific"
        ],
        true
    ),

    createProduct(
        3,
        "Adjustable Coilovers",
        "Suspension",
        "TorqueX Performance",
        65000,
        75000,
        "coilovers.jpg",
        4.9,
        8,
        "Adjustable suspension kit for compatible vehicles requiring ride height adjustment.",
        [
            "Type" => "Coilover Suspension",
            "Adjustment" => "Ride Height",
            "Package" => "Set of Four",
            "Installation" => "Professional Required"
        ],
        true
    ),

    createProduct(
        4,
        "18-inch Alloy Wheels",
        "Wheels & Tyres",
        "TorqueX Wheels",
        85000,
        95000,
        "alloy-wheels.jpg",
        4.8,
        10,
        "Sport-style alloy wheels with a premium finish.",
        [
            "Diameter" => "18 Inches",
            "Material" => "Aluminium Alloy",
            "Package" => "Set of Four",
            "Fitment" => "Check PCD and Offset"
        ],
        true
    ),

    createProduct(
        5,
        "LED Headlights",
        "Lighting",
        "TorqueX Lighting",
        18500,
        22000,
        "headlights.jpg",
        4.6,
        20,
        "LED headlight assemblies for compatible automotive lighting systems.",
        [
            "Technology" => "LED",
            "Voltage" => "12V",
            "Package" => "Pair",
            "Fitment" => "Vehicle Specific"
        ],
        true
    ),

    createProduct(
        6,
        "Carbon Fibre Steering Wheel",
        "Accessories",
        "TorqueX Interior",
        28000,
        32000,
        "steering-wheel.jpg",
        4.9,
        7,
        "Sport-inspired steering wheel with a carbon fibre style finish.",
        [
            "Finish" => "Carbon Fibre Style",
            "Design" => "Sport",
            "Fitment" => "Vehicle Specific",
            "Installation" => "Professional Required"
        ],
        true
    ),

    createProduct(
        7,
        "Performance Air Filter",
        "Engine Parts",
        "TorqueX Performance",
        4500,
        5500,
        "air-filter.jpg",
        4.5,
        40,
        "Replacement air filter designed for compatible engine intake systems.",
        [
            "Type" => "Performance Air Filter",
            "Application" => "Engine Intake",
            "Package" => "Single Unit",
            "Fitment" => "Vehicle Specific"
        ],
        true
    ),

    createProduct(
        8,
        "HD Dash Camera",
        "Accessories",
        "TorqueX Electronics",
        12500,
        15000,
        "dashcam.jpg",
        4.7,
        25,
        "Dashboard camera for recording everyday driving journeys.",
        [
            "Resolution" => "1080p",
            "Recording" => "Loop Recording",
            "Power" => "USB",
            "Storage" => "MicroSD"
        ],
        true
    ),


// ==========================================
// ENGINE PARTS
// ==========================================

    createProduct(
        9,
        "Iridium Spark Plugs",
        "Engine Parts",
        "TorqueX Engine",
        6500,
        8000,
        "iridium-spark-plugs.jpg",
        4.8,
        30,
        "Iridium spark plugs for compatible petrol engines.",
        [
            "Electrode" => "Iridium",
            "Package" => "Set of Four",
            "Engine Type" => "Petrol",
            "Fitment" => "Vehicle Specific"
        ]
    ),

    createProduct(
        10,
        "Engine Oil Filter",
        "Engine Parts",
        "TorqueX Engine",
        1800,
        2200,
        "oil-filter.jpg",
        4.5,
        50,
        "Replacement engine oil filter for routine vehicle maintenance.",
        [
            "Type" => "Oil Filter",
            "Application" => "Engine Lubrication",
            "Package" => "Single Unit",
            "Fitment" => "Vehicle Specific"
        ]
    ),

    createProduct(
        11,
        "Fuel Injector Set",
        "Engine Parts",
        "TorqueX Engine",
        24000,
        28000,
        "fuel-injectors.jpg",
        4.7,
        10,
        "Replacement fuel injectors for compatible petrol injection systems.",
        [
            "Type" => "Fuel Injector",
            "Package" => "Set of Four",
            "Fuel" => "Petrol",
            "Installation" => "Professional Required"
        ]
    ),

    createProduct(
        12,
        "Engine Timing Belt",
        "Engine Parts",
        "TorqueX Engine",
        7500,
        9000,
        "timing-belt.jpg",
        4.6,
        18,
        "Replacement timing belt for compatible engine timing systems.",
        [
            "Material" => "Reinforced Rubber",
            "Type" => "Timing Belt",
            "Package" => "Single Unit",
            "Fitment" => "Engine Specific"
        ]
    ),


// ==========================================
// BRAKING SYSTEMS
// ==========================================

    createProduct(
        13,
        "Ventilated Brake Discs",
        "Braking Systems",
        "TorqueX Braking",
        22000,
        26000,
        "brake-discs.jpg",
        4.8,
        15,
        "Ventilated brake discs for compatible disc braking systems.",
        [
            "Material" => "Cast Iron",
            "Design" => "Ventilated",
            "Package" => "Pair",
            "Fitment" => "Vehicle Specific"
        ]
    ),

    createProduct(
        14,
        "Performance Brake Calipers",
        "Braking Systems",
        "TorqueX Braking",
        42000,
        50000,
        "brake-calipers.jpg",
        4.9,
        6,
        "Sport-style brake calipers for compatible braking system upgrades.",
        [
            "Finish" => "Red",
            "Type" => "Disc Brake Caliper",
            "Package" => "Pair",
            "Installation" => "Professional Required"
        ]
    ),

    createProduct(
        15,
        "DOT 4 Brake Fluid",
        "Braking Systems",
        "TorqueX Braking",
        1800,
        2200,
        "brake-fluid.jpg",
        4.6,
        45,
        "Brake fluid intended for vehicles requiring DOT 4 specifications.",
        [
            "Grade" => "DOT 4",
            "Volume" => "500 ml",
            "Application" => "Hydraulic Brakes",
            "Compatibility" => "Check Owner Manual"
        ]
    ),

    createProduct(
        16,
        "Stainless Steel Brake Lines",
        "Braking Systems",
        "TorqueX Braking",
        9500,
        11500,
        "brake-lines.jpg",
        4.7,
        14,
        "Braided brake line kit for compatible hydraulic braking systems.",
        [
            "Material" => "Stainless Steel Braid",
            "Type" => "Hydraulic Brake Lines",
            "Package" => "Kit",
            "Fitment" => "Vehicle Specific"
        ]
    ),

    createProduct(
        17,
        "Brake Master Cylinder",
        "Braking Systems",
        "TorqueX Braking",
        14500,
        17000,
        "brake-master-cylinder.jpg",
        4.6,
        0,
        "Replacement master cylinder for compatible hydraulic brake systems.",
        [
            "Type" => "Master Cylinder",
            "Application" => "Hydraulic Brakes",
            "Package" => "Single Unit",
            "Installation" => "Professional Required"
        ]
    ),


// ==========================================
// SUSPENSION
// ==========================================

    createProduct(
        18,
        "Gas Shock Absorbers",
        "Suspension",
        "TorqueX Suspension",
        18500,
        22000,
        "shock-absorbers.jpg",
        4.7,
        22,
        "Gas shock absorbers designed for compatible suspension systems.",
        [
            "Type" => "Gas Charged",
            "Package" => "Pair",
            "Application" => "Suspension",
            "Fitment" => "Vehicle Specific"
        ]
    ),

    createProduct(
        19,
        "Lowering Springs",
        "Suspension",
        "TorqueX Suspension",
        24000,
        29000,
        "lowering-springs.jpg",
        4.8,
        12,
        "Sport suspension springs for compatible ride height modification projects.",
        [
            "Material" => "Spring Steel",
            "Finish" => "Red",
            "Package" => "Set of Four",
            "Fitment" => "Vehicle Specific"
        ]
    ),

    createProduct(
        20,
        "Suspension Control Arms",
        "Suspension",
        "TorqueX Suspension",
        16500,
        19500,
        "control-arms.jpg",
        4.6,
        16,
        "Replacement control arms for compatible vehicle suspension assemblies.",
        [
            "Type" => "Control Arm",
            "Package" => "Pair",
            "Application" => "Suspension",
            "Fitment" => "Vehicle Specific"
        ]
    ),

    createProduct(
        21,
        "Anti-Roll Bar",
        "Suspension",
        "TorqueX Suspension",
        19500,
        23000,
        "anti-roll-bar.jpg",
        4.7,
        9,
        "Anti-roll bar kit for compatible suspension systems.",
        [
            "Material" => "Steel",
            "Type" => "Stabilizer Bar",
            "Package" => "Kit",
            "Installation" => "Professional Required"
        ]
    ),

    createProduct(
        22,
        "Suspension Bush Kit",
        "Suspension",
        "TorqueX Suspension",
        5500,
        7000,
        "suspension-bush-kit.jpg",
        4.5,
        28,
        "Replacement suspension bush kit for compatible suspension components.",
        [
            "Material" => "Polyurethane",
            "Package" => "Multi-Piece Kit",
            "Application" => "Suspension",
            "Fitment" => "Vehicle Specific"
        ]
    ),


// ==========================================
// WHEELS AND TYRES
// ==========================================

    createProduct(
        23,
        "17-inch Sport Alloy Wheels",
        "Wheels & Tyres",
        "TorqueX Wheels",
        68000,
        78000,
        "sport-alloy-wheels.jpg",
        4.8,
        8,
        "Sport-style alloy wheels with a modern multi-spoke design.",
        [
            "Diameter" => "17 Inches",
            "Material" => "Aluminium Alloy",
            "Package" => "Set of Four",
            "Fitment" => "Check PCD and Offset"
        ]
    ),

    createProduct(
        24,
        "Performance Tyres",
        "Wheels & Tyres",
        "TorqueX Wheels",
        28000,
        33000,
        "performance-tyres.jpg",
        4.8,
        24,
        "Road tyres intended for compatible wheel and vehicle specifications.",
        [
            "Type" => "Road Tyre",
            "Example Size" => "225/45 R17",
            "Package" => "Single Tyre",
            "Fitment" => "Check Vehicle Requirements"
        ]
    ),

    createProduct(
        25,
        "Wheel Spacer Kit",
        "Wheels & Tyres",
        "TorqueX Wheels",
        8500,
        10000,
        "wheel-spacers.jpg",
        4.6,
        18,
        "Wheel spacer kit for compatible hub and wheel configurations.",
        [
            "Material" => "Aluminium Alloy",
            "Package" => "Pair",
            "Application" => "Wheel Fitment",
            "Installation" => "Professional Required"
        ]
    ),

    createProduct(
        26,
        "Locking Wheel Nuts",
        "Wheels & Tyres",
        "TorqueX Wheels",
        3200,
        4000,
        "locking-wheel-nuts.jpg",
        4.5,
        32,
        "Locking wheel nuts with a matching removal key.",
        [
            "Material" => "Steel",
            "Package" => "Four Nuts and Key",
            "Type" => "Wheel Security",
            "Fitment" => "Check Thread Size"
        ]
    ),

    createProduct(
        27,
        "Tyre Pressure Monitoring Kit",
        "Wheels & Tyres",
        "TorqueX Electronics",
        9500,
        12000,
        "tpms-kit.jpg",
        4.7,
        17,
        "Digital tyre pressure monitoring kit with external sensors.",
        [
            "Type" => "Wireless TPMS",
            "Sensors" => "Four",
            "Display" => "Digital",
            "Application" => "Tyre Monitoring"
        ]
    ),


// ==========================================
// LIGHTING
// ==========================================

    createProduct(
        28,
        "LED Tail Lights",
        "Lighting",
        "TorqueX Lighting",
        16500,
        19500,
        "led-tail-lights.jpg",
        4.7,
        14,
        "LED rear light assemblies for compatible vehicles.",
        [
            "Technology" => "LED",
            "Voltage" => "12V",
            "Package" => "Pair",
            "Fitment" => "Vehicle Specific"
        ]
    ),

    createProduct(
        29,
        "LED Fog Lights",
        "Lighting",
        "TorqueX Lighting",
        6500,
        8000,
        "led-fog-lights.jpg",
        4.6,
        26,
        "LED fog light kit for compatible automotive lighting systems.",
        [
            "Technology" => "LED",
            "Voltage" => "12V",
            "Package" => "Pair",
            "Fitment" => "Check Mounting Size"
        ]
    ),

    createProduct(
        30,
        "Daytime Running Lights",
        "Lighting",
        "TorqueX Lighting",
        4200,
        5500,
        "daytime-running-lights.jpg",
        4.5,
        30,
        "LED daytime running light kit for compatible installations.",
        [
            "Technology" => "LED",
            "Colour" => "White",
            "Voltage" => "12V",
            "Package" => "Pair"
        ]
    ),

    createProduct(
        31,
        "Interior Ambient Lighting",
        "Lighting",
        "TorqueX Lighting",
        5500,
        7000,
        "ambient-lighting.jpg",
        4.8,
        22,
        "Decorative interior lighting kit with selectable colours.",
        [
            "Technology" => "RGB LED",
            "Application" => "Vehicle Interior",
            "Power" => "12V",
            "Package" => "Lighting Kit"
        ]
    ),

    createProduct(
        32,
        "Sequential Turn Signals",
        "Lighting",
        "TorqueX Lighting",
        4800,
        6000,
        "sequential-turn-signals.jpg",
        4.6,
        0,
        "Sequential LED turn signal assemblies for compatible vehicles.",
        [
            "Technology" => "LED",
            "Colour" => "Amber",
            "Package" => "Pair",
            "Fitment" => "Vehicle Specific"
        ]
    ),


// ==========================================
// ACCESSORIES
// ==========================================

    createProduct(
        33,
        "Premium Floor Mats",
        "Accessories",
        "TorqueX Interior",
        7500,
        9500,
        "floor-mats.jpg",
        4.7,
        25,
        "Premium interior floor mats with a sport-inspired finish.",
        [
            "Material" => "Synthetic Leather",
            "Colour" => "Black and Red",
            "Package" => "Full Set",
            "Fitment" => "Check Vehicle Dimensions"
        ]
    ),

    createProduct(
        34,
        "Wireless Car Charger",
        "Accessories",
        "TorqueX Electronics",
        4500,
        5500,
        "wireless-car-charger.jpg",
        4.6,
        35,
        "Wireless charging phone holder for compatible smartphones.",
        [
            "Charging" => "Wireless",
            "Example Output" => "15W Maximum",
            "Mount" => "Air Vent",
            "Power Input" => "USB"
        ]
    ),

    createProduct(
        35,
        "Digital Tyre Inflator",
        "Accessories",
        "TorqueX Electronics",
        8500,
        10500,
        "tyre-inflator.jpg",
        4.8,
        20,
        "Portable tyre inflator with a digital pressure display.",
        [
            "Display" => "Digital",
            "Power" => "12V",
            "Application" => "Tyre Inflation",
            "Design" => "Portable"
        ]
    ),

    createProduct(
        36,
        "OBD-II Diagnostic Scanner",
        "Accessories",
        "TorqueX Electronics",
        11500,
        14000,
        "obd2-scanner.jpg",
        4.8,
        15,
        "Diagnostic scanner for reading supported vehicle fault codes.",
        [
            "Interface" => "OBD-II",
            "Display" => "Digital",
            "Function" => "Read Fault Codes",
            "Compatibility" => "Supported OBD-II Vehicles"
        ]
    )

];


// ==========================================
// PRODUCT HELPER FUNCTIONS
// ==========================================


// Find a product using its ID

function getProductById($id) {

    global $products;

    foreach ($products as $product) {

        if ($product["id"] === (int) $id) {
            return $product;
        }

    }

    return null;
}


// Get homepage featured products

function getFeaturedProducts() {

    global $products;

    return array_values(array_filter(
        $products,
        function ($product) {
            return $product["featured"];
        }
    ));
}


// Get products belonging to a category

function getProductsByCategory($category) {

    global $products;

    return array_values(array_filter(
        $products,
        function ($product) use ($category) {
            return $product["category"] === $category;
        }
    ));
}


// Calculate discount percentage

function getProductDiscount($product) {

    if (
        $product["old_price"] <= 0 ||
        $product["old_price"] <= $product["price"]
    ) {
        return 0;
    }

    return round(
        (
            ($product["old_price"] - $product["price"])
            / $product["old_price"]
        ) * 100
    );
}


// Format price in Pakistani Rupees

function formatProductPrice($price) {

    return "Rs. " . number_format($price);

}


// Get all unique product brands

function getProductBrands() {

    global $products;

    $brands = array_unique(
        array_column($products, "brand")
    );

    sort($brands);

    return array_values($brands);
}


// Get related products

function getRelatedProducts($productId, $limit = 4) {

    $currentProduct = getProductById($productId);

    if (!$currentProduct) {
        return [];
    }

    $relatedProducts = getProductsByCategory(
        $currentProduct["category"]
    );

    $relatedProducts = array_filter(
        $relatedProducts,
        function ($product) use ($productId) {
            return $product["id"] !== (int) $productId;
        }
    );

    return array_slice(
        array_values($relatedProducts),
        0,
        $limit
    );
}


// Load live product information from MySQL.
// Keep the original catalogue for the import script.

if (PHP_SAPI !== 'cli') {

    require __DIR__ . '/../config/database.php';

    $statement = $pdo->query("
        SELECT
            products.*,
            categories.name AS category
        FROM products
        INNER JOIN categories
            ON products.category_id = categories.id
        ORDER BY products.id
    ");

    $products = $statement->fetchAll();

    foreach ($products as &$product) {

        $product['id'] = (int) $product['id'];
        $product['price'] = (float) $product['price'];

        $product['old_price'] =
            $product['old_price'] !== null
            ? (float) $product['old_price']
            : null;

        $product['stock'] = (int) $product['stock'];
        $product['rating'] = (float) $product['rating'];

        $product['specifications'] = json_decode(
            $product['specifications'] ?? '[]',
            true
        ) ?? [];

    }

    unset($product);

    $productCategories = $pdo->query("
        SELECT name FROM categories ORDER BY id
    ")->fetchAll(PDO::FETCH_COLUMN);

}
