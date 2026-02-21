<?php
// header.php
require 'config.php';
?>
<header class="bg-starbucks-green text-green p-4 rounded-lg mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold">Starbucks POS System</h1>
       <p class="text-sm">
    Welcome, 
    <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Guest'; ?> 
    (<?php echo isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role']) : 'No Role'; ?>)
</p>
    </div>
    <div class="flex items-center space-x-4">
        <span><?php echo date('M j, Y g:i A'); ?></span>
        <a href="logout.php" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded text-white">Logout</a>
    </div>
    <script>
// Function to update the live date & time
function updateDateTime() {
    const now = new Date();

    // Format date (e.g. September 11, 2025)
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    const dateStr = now.toLocaleDateString(undefined, options);

    // Format time (HH:MM:SS)
    const timeStr = now.toLocaleTimeString();

    // Example: Countdown until midnight
    const tomorrow = new Date();
    tomorrow.setHours(24, 0, 0, 0);
    const diff = tomorrow - now;

    const hours = String(Math.floor(diff / (1000 * 60 * 60))).padStart(2, '0');
    const minutes = String(Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60))).padStart(2, '0');
    const seconds = String(Math.floor((diff % (1000 * 60)) / 1000)).padStart(2, '0');

    const countdownStr = ` | ⏳ ${hours}:${minutes}:${seconds} until midnight`;

    // Inject into header
    document.getElementById('datetime').textContent = `${dateStr} ${timeStr}${countdownStr}`;
}

// Update every second
setInterval(updateDateTime, 1000);
updateDateTime();
</script>
</header>   

<nav class="bg-green-100 p-3 rounded-lg mb-6">
    <div class="flex flex-wrap gap-2">
        <a href="cashier_dashboard.php" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Dashboard</a>
        <a href="orders.php" class="bg-green-600 text-black-700 px-4 py-2 rounded hover:bg-green-400">Order Management</a>
        <a href="inventory.php" class="bg-green-600 text-gray-700 px-4 py-2 rounded hover:bg-green-400">Inventory</a>
        <a href="customers.php" class="bg-green-600 text-gray-700 px-4 py-2 rounded hover:bg-green-400">Customers</a>
        <a href="reports.php" class="bg-green-600 text-gray-700 px-4 py-2 rounded hover:bg-green-400">Reports</a>
    </div>
</nav>