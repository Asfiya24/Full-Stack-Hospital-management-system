<?php
session_start();

include('header.php');
include('includes/connection.php');
?>
        <div class="page-wrapper">
            <div class="content">
                <div class="row">
                    <div class="col-sm-4 col-3">
                        <h4 class="page-title">Online appointment</h4>
                    </div>
                    <?php 
                    if($_SESSION['role']==1){?>
                    <div class="col-sm-8 col-9 text-right m-b-20">
                        <a href="add-patient.php" class="btn btn-primary btn-rounded float-right"><i class="fa fa-plus"></i> Add to patient list</a>
                    </div>
                <?php } ?>
                </div>
                    
                <div class="table-responsive">
                                    <table class="datatable table table-stripped ">
                                    <thead>
                                        <tr>
                                            <th>NAme</th>
                                            <th>Email</th>
                                            <th>DOB</th>
                                            <th>Number</th>
                                            <th>Gender</th>
                                            <th>Address</th>
                                            <th>Message</th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                       
                                        $fetch_query = mysqli_query($connection, "select * from appoinment");
                                        while($row = mysqli_fetch_array($fetch_query))
                                        {
                                        ?>
                                        <tr>
                                            <td><?php echo $row['name']; ?></td>
                                            <td><?php echo $row['email']; ?></td>
                                            <td><?php echo $row['dob']; ?></td>
                                            <td><?php echo $row['number']; ?></td>
                                            <td><?php echo $row['gender']; ?></td>
                                            <td><?php echo $row['address']; ?></td>
                                            <td><?php echo $row['message']; ?></td>
                                           
                                            
                                        </tr>
                                    <?php } ?>
                                    </tbody>
                                </table>
                            </div>
				
            </div>
            
        </div>


<?php include('footer.php'); ?>
<script language="JavaScript" type="text/javascript">
function confirmDelete(){
    return confirm('Are you sure want to delete this Employee?');
}
</script>
