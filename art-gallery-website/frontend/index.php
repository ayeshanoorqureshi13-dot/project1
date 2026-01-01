<?php
$page_title = 'Gallery';
require_once 'includes/header.php';
require_once '../backend/db.php';

// Get all paintings
$stmt = $pdo->query("SELECT * FROM paintings ORDER BY created_at DESC");
$paintings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get unique categories
$categoryStmt = $pdo->query("SELECT DISTINCT category FROM paintings WHERE category IS NOT NULL");
$categories = $categoryStmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-yellow-50 to-gray-100 py-16">
    <div class="container mx-auto px-4 text-center">
        <h1 class="heading-font text-5xl md:text-6xl font-bold text-gray-800 mb-6">
            Discover Timeless Art
        </h1>
        <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
            Explore our curated collection of masterpieces from world-renowned artists and emerging talents.
        </p>
        <a href="#gallery" class="bg-yellow-600 text-white px-8 py-3 rounded-lg text-lg font-medium hover:bg-yellow-700 transition">
            Browse Collection
        </a>
    </div>
</section>

<!-- Gallery Section -->
<section id="gallery" class="py-12">
    <div class="container mx-auto px-4">
        <!-- Filter -->
        <div class="mb-8">
            <h2 class="heading-font text-3xl font-bold text-gray-800 mb-6 text-center">Our Collection</h2>
            <div class="flex flex-wrap justify-center gap-2 mb-6">
                <button class="filter-btn px-4 py-2 rounded-full bg-yellow-600 text-white" data-category="all">All</button>
                <?php foreach ($categories as $category): ?>
                    <button class="filter-btn px-4 py-2 rounded-full bg-gray-200 hover:bg-gray-300" data-category="<?php echo htmlspecialchars($category); ?>">
                        <?php echo htmlspecialchars($category); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Paintings Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <?php foreach ($paintings as $painting): ?>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition painting-card" 
                     data-category="<?php echo htmlspecialchars($painting['category']); ?>">
                    <a href="painting.php?id=<?php echo $painting['id']; ?>">
                        <div class="h-64 overflow-hidden">
                            <img src="/art-gallery-website/uploads/paintings/<?php echo htmlspecialchars($painting['image_path'] ?? 'default.jpg'); ?>" 
                                 alt="<?php echo htmlspecialchars($painting['title']); ?>"
                                 class="w-full h-full object-cover hover:scale-105 transition duration-500">
                        </div>
                    </a>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <a href="painting.php?id=<?php echo $painting['id']; ?>" class="hover:text-yellow-600">
                                <?php echo htmlspecialchars($painting['title']); ?>
                            </a>
                        </h3>
                        <p class="text-gray-600 mb-2">by <?php echo htmlspecialchars($painting['artist']); ?></p>
                        <div class="flex justify-between items-center mt-4">
                            <span class="text-2xl font-bold text-yellow-600">
                                $<?php echo number_format($painting['price'], 2); ?>
                            </span>
                            <?php if ($painting['stock'] > 0): ?>
                                <button class="add-to-cart bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-900 transition"
                                        data-id="<?php echo $painting['id']; ?>">
                                    <i class="fas fa-cart-plus mr-2"></i>Add to Cart
                                </button>
                            <?php else: ?>
                                <span class="text-red-500 font-medium">Out of Stock</span>
                            <?php endif; ?>
                        </div>
                        <?php if ($painting['stock'] > 0 && $painting['stock'] < 5): ?>
                            <p class="text-sm text-red-500 mt-2">Only <?php echo $painting['stock']; ?> left!</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($paintings)): ?>
            <div class="text-center py-12">
                <i class="fas fa-palette text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-2xl text-gray-600 mb-2">No Paintings Available</h3>
                <p class="text-gray-500">Check back soon for new additions to our collection.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
    // Filter functionality
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Update active button
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.remove('bg-yellow-600', 'text-white');
                b.classList.add('bg-gray-200', 'hover:bg-gray-300');
            });
            this.classList.remove('bg-gray-200', 'hover:bg-gray-300');
            this.classList.add('bg-yellow-600', 'text-white');

            // Filter paintings
            const category = this.dataset.category;
            const paintings = document.querySelectorAll('.painting-card');
            
            paintings.forEach(painting => {
                if (category === 'all' || painting.dataset.category === category) {
                    painting.style.display = 'block';
                } else {
                    painting.style.display = 'none';
                }
            });
        });
    });
</script>

<?php require_once 'includes/footer.php'; ?>