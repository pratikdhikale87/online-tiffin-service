<?php
include 'partials/header.php';
// Fetch tiffin data
$tiffinQuery = "SELECT tiffin_id, tiffin_name, tiffin_description, tiffin_image, tiffin_style FROM tiffins";
$result = mysqli_query($connection, $tiffinQuery);

?>




<section class="dashboard">
    <div class="container dashboard__container">
        <button id="show__sidebar-btn" class="sidebar__toggle"><i class="uil uil-angle-right-b"></i></button>
        <button id="hide__sidebar-btn" class="sidebar__toggle"><i class="uil uil-angle-left"></i></button>
        <aside>
            <ul>
                <li><a href="index.php"><i class="uil uil-create-dashboard"></i>
                <h5>View order</h5></a></li>
                <?php if(isset($_SESSION['user_is_admin'])) : ?>
               <li><a href="tiffin_form.php"><i class="uil uil-user-plus"></i>
                <h5>Add Tiffin</h5></a></li>
                <li><a href="#" class="active"><i class="uil uil-users-alt"></i>
                <h5>Delete Tiffin</h5></a></li>
               
                <?php endif ?>
            </ul>
        </aside>
         <main>
            <h2>Orders</h2>

            <?php if (mysqli_num_rows($result) > 0): ?>
                <table class="tiffin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Image</th>
                            <th>Style</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $row['tiffin_id']; ?></td>
                                <td><?php echo $row['tiffin_name']; ?></td>
                                <td><?php echo $row['tiffin_description']; ?></td>
                                <td><img src="../<?php echo $row['tiffin_image']; ?>" alt="<?php echo $row['tiffin_name']; ?>" width="50px" height="30px"></td>
                                <td><?php echo $row['tiffin_style']; ?></td>
                                <td>
                                    <!-- Add delete button with a confirmation prompt -->
                                    <form action="../delete_tiffin.php" method="post" onsubmit="return confirm('Are you sure you want to delete this tiffin?');">
                                        <input type="hidden" name="tiffin_id" value="<?php echo $row['tiffin_id']; ?>">
                                        <button type="submit" class="btn sn danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No tiffins available.</p>
            <?php endif; ?>
            
    </div>
</section>

<?php
include '../partials/footer.php'
?>