<footer class="bg-gray-900 text-white mt-16">
    <div class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- About -->
            <div>
                <h3 class="heading-font text-2xl font-bold mb-4">Art Gallery</h3>
                <p class="text-gray-300 mb-4">
                    Discover and collect beautiful artworks from talented artists around the world.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-facebook text-2xl"></i></a>
                    <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-instagram text-2xl"></i></a>
                    <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-twitter text-2xl"></i></a>
                    <a href="#" class="text-gray-300 hover:text-white"><i class="fab fa-pinterest text-2xl"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-xl font-bold mb-4">Quick Links</h4>
                <ul class="space-y-2">
                    <li><a href="/art-gallery-website/frontend/index.php" class="text-gray-300 hover:text-yellow-400">Gallery</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="/art-gallery-website/frontend/profile.php" class="text-gray-300 hover:text-yellow-400">My Profile</a></li>
                        <li><a href="/art-gallery-website/frontend/cart.php" class="text-gray-300 hover:text-yellow-400">My Cart</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="text-xl font-bold mb-4">Contact Us</h4>
                <ul class="space-y-2 text-gray-300">
                    <li class="flex items-center">
                        <i class="fas fa-map-marker-alt mr-3 text-yellow-400"></i>
                        123 Art Street, Gallery City
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-phone mr-3 text-yellow-400"></i>
                        +1 (555) 123-4567
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-envelope mr-3 text-yellow-400"></i>
                        info@artgallery.com
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
            <p>&copy; <?php echo date('Y'); ?> Art Gallery. All rights reserved.</p>
            <p class="mt-2 text-sm">All artworks are copyrighted by their respective artists.</p>
        </div>
    </div>
</footer>

<script>
    // Add to cart functionality
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('add-to-cart')) {
            e.preventDefault();
            const paintingId = e.target.dataset.id;
            
            fetch('/art-gallery-website/backend/actions/add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'painting_id=' + paintingId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Added to cart successfully!');
                    // Update cart count
                    const cartCount = document.querySelectorAll('.cart-count');
                    cartCount.forEach(el => {
                        el.textContent = data.cart_count;
                    });
                } else {
                    alert(data.message || 'Please login to add items to cart');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred');
            });
        }
    });
</script>
</body>
</html>