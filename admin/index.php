<?php
include 'partials/header.php';
// require 'config/database.php'; // Make sure to include your database configuration file

// Fetch orders from the database
$fetch_orders_query = "SELECT * FROM orders";
$fetch_orders_result = mysqli_query($connection, $fetch_orders_query);
?>



<section class="dashboard">
    <div class="container_var dashboard__container">
        <button id="show__sidebar-btn" class="sidebar__toggle"><i class="uil uil-angle-right-b"></i></button>
        <button id="hide__sidebar-btn" class="sidebar__toggle"><i class="uil uil-angle-left"></i></button>
        <aside>
            <ul>
                
                <li><a href="index.php"   class="active"><i class="uil uil-create-dashboard"></i>
                <h5>View orders</h5></a></li>
                
                <li><a href="tiffin_form.php"><i class="uil uil-user-plus"></i>
                <h5>Add Tiffin</h5></a></li>
                <li><a href="del_tiffin.php"><i class="uil uil-users-alt"></i>
                <h5>Delete Tiffin</h5></a></li>
                
                
            </ul>
        </aside>
        <main>
            <h2>orders</h2>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Mobile Number</th>
                        <th>Preferred Time</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Address</th>
                      
                        
                        
                            <th>T_id</th>
                        <th>Payment Status</th>
                       
                        <th>Delivery Status</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = mysqli_fetch_assoc($fetch_orders_result)): ?>
                        <tr>
                            <td><?= $order['name']; ?></td>
                            <td><?= $order['mobileno']; ?></td>
                            <td><?= $order['preferred_time']; ?></td>
                            <td><?= $order['start_date']; ?></td>
                            <td><?= $order['end_date']; ?></td>
                            <td><?= $order['address']; ?></td>
                            
                        
                                <td><?= $order['tiffin_id']; ?></td>
                            <td><a href="edit-order.php?id=<?= $order['id']; ?>" class="btn sn">Completed</a></td>
                            <td><a href="edit-order.php?id=<?= $order['id']; ?>" class="btn sn">Uncomplete</a></td>
                           
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </main>
    </div>
</section>

<?php
include '../partials/footer.php'
?>