<?php
require_once '../backend/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$painting_id = $_GET['id'];

// Get painting details
$stmt = $pdo->prepare("SELECT * FROM paintings WHERE id = ?");
$stmt->execute([$painting_id]);
$painting = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$painting) {
    header('Location: index.php');
    exit();
}

// Get reviews
$reviewStmt = $pdo->prepare("SELECT r.*, u.username FROM reviews r JOIN users u ON r.user_id = u.id WHERE painting_id = ? ORDER BY created_at DESC");
$reviewStmt->execute([$painting_id]);
$reviews = $reviewStmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = $painting['title'];
require_once 'includes/header.php';
?>

<div class="container mx-auto px-4 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Painting Image -->
        <div>
            <div class="bg-white rounded-lg shadow-xl overflow-hidden">
                <img src="/art-gallery-website/uploads/paintings/<?php echo htmlspecialchars($painting['image_path'] ?? 'default.jpg'); ?>" 
                     alt="<?php echo htmlspecialchars($painting['title']); ?>"
                     class="w-full h-auto">
            </div>
        </div>

        <!-- Painting Details -->
        <div>
            <h1 class="heading-font text-4xl font-bold text-gray-800 mb-4">
                <?php echo htmlspecialchars($painting['title']); ?>
            </h1>
            <p class="text-2xl text-gray-600 mb-6">by <?php echo htmlspecialchars($painting['artist']); ?></p>
            
            <div class="mb-6">
                <span class="text-3xl font-bold text-yellow-600">
                    $<?php echo number_format($painting['price'], 2); ?>
                </span>
                <?php if ($painting['stock'] > 0): ?>
                    <span class="ml-4 text-green-600">
                        <i class="fas fa-check-circle"></i> In Stock (<?php echo $painting['stock']; ?> available)
                    </span>
                <?php else: ?>
                    <span class="ml-4 text-red-600">
                        <i class="fas fa-times-circle"></i> Out of Stock
                    </span>
                <?php endif; ?>
            </div>

            <div class="mb-8">
                <h3 class="text-xl font-bold text-gray-800 mb-3">Description</h3>
                <p class="text-gray-600 leading-relaxed">
                    <?php echo nl2br(htmlspecialchars($painting['description'])); ?>
                </p>
            </div>

            <div class="mb-8">
                <h3 class="text-xl font-bold text-gray-800 mb-3">Details</h3>
                <ul class="space-y-2 text-gray-600">
                    <li><strong>Category:</strong> <?php echo htmlspecialchars($painting['category']); ?></li>
                    <li><strong>Added:</strong> <?php echo date('F j, Y', strtotime($painting['created_at'])); ?></li>
                </ul>
            </div>

            <?php if ($painting['stock'] > 0): ?>
                <div class="flex space-x-4 mb-12">
                    <button class="add-to-cart bg-gray-800 text-white px-8 py-3 rounded-lg text-lg font-medium hover:bg-gray-900 transition flex items-center"
                            data-id="<?php echo $painting['id']; ?>">
                        <i class="fas fa-cart-plus mr-3"></i> Add to Cart
                    </button>
                    <a href="checkout.php?painting_id=<?php echo $painting['id']; ?>" 
                       class="bg-yellow-600 text-white px-8 py-3 rounded-lg text-lg font-medium hover:bg-yellow-700 transition flex items-center">
                        <i class="fas fa-bolt mr-3"></i> Buy Now
                    </a>
                </div>
            <?php endif; ?>

            <!-- Reviews Section -->
            <div>
                <h3 class="text-2xl font-bold text-gray-800 mb-6">Customer Reviews</h3>
                
                <!-- Add Review Form -->
                <?php if (isLoggedIn()): ?>
                    <div class="bg-gray-50 p-6 rounded-lg mb-8">
                        <h4 class="text-lg font-bold text-gray-800 mb-4">Add Your Review</h4>
                        <form action="/art-gallery-website/backend/actions/review_action.php" method="POST">
                            <input type="hidden" name="painting_id" value="<?php echo $painting['id']; ?>">
                            <div class="mb-4">
                                <label class="block text-gray-700 mb-2">Rating</label>
                                <div class="flex space-x-1">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <label>
                                            <input type="radio" name="rating" value="<?php echo $i; ?>" class="hidden" required>
                                            <i class="far fa-star text-2xl cursor-pointer text-gray-300 hover:text-yellow-400 review-star" data-rating="<?php echo $i; ?>"></i>
                                        </label>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <div class="mb-4">
                                <textarea name="comment" rows="3" placeholder="Share your thoughts about this painting..." 
                                          class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent" required></textarea>
                            </div>
                            <button type="submit" class="bg-yellow-600 text-white px-6 py-2 rounded-lg hover:bg-yellow-700">
                                Submit Review
                            </button>
                        </form>
                    </div>
                <?php endif; ?>

                <!-- Reviews List -->
                <div class="space-y-6">
                    <?php if (!empty($reviews)): ?>
                        <?php foreach ($reviews as $review): ?>
                            <div class="border-b pb-6">
                                <div class="flex justify-between items-center mb-2">
                                    <div>
                                        <span class="font-bold text-gray-800"><?php echo htmlspecialchars($review['username']); ?></span>
                                        <span class="text-gray-500 text-sm ml-2">
                                            <?php echo date('M j, Y', strtotime($review['created_at'])); ?>
                                        </span>
                                    </div>
                                    <div class="flex text-yellow-400">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star <?php echo $i <= $review['rating'] ? 'text-yellow-400' : 'text-gray-300'; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <p class="text-gray-600"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-8">No reviews yet. Be the first to review!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Star rating interaction
    document.querySelectorAll('.review-star').forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.dataset.rating;
            const stars = this.parentNode.parentNode.querySelectorAll('.review-star');
            
            stars.forEach((s, index) => {
                if (index < rating) {
                    s.classList.remove('far', 'text-gray-300');
                    s.classList.add('fas', 'text-yellow-400');
                } else {
                    s.classList.remove('fas', 'text-yellow-400');
                    s.classList.add('far', 'text-gray-300');
                }
            });
            
            // Update radio button
            this.parentNode.querySelector('input[type="radio"]').checked = true;
        });
    });
</script>

<?php require_once 'includes/footer.php'; ?>