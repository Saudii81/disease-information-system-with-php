<?php include 'setting/system.php'; ?>
<?php include 'theme/head.php'; ?>
<?php include 'theme/sidebar.php'; ?>
<?php include 'session.php'; ?>



<!-- !PAGE CONTENT! -->
<div class="w3-main" style="margin-left:300px;margin-top:43px;">

  <!-- Header -->
  <header class="w3-container" style="padding-top:22px">
    <h5><b><i class="fa fa-dashboard"></i> Disease Management</b></h5>
  </header>
 
 <?php include 'inc/data.php'; ?>

 
 			foreach($res as $n){ ?>
                         <tr>
                         	<td>
                         		<input type="checkbox" name="selector[]" value="<?php echo $n->id ?>">
                         	</td>
                         	<td> <?php echo $n->id; ?> </td>
                         	<td>  <?php echo $n->name; ?> </td>
                         </tr> 
	 				<?php }

	 				?>
	 			</tbody>
	 		</table>

	 		<?php include('inc/modal-delete.php'); ?>
	 	</form>
	 	</div>

	 	<div class="col-md-6">
	 		<div class="panel panel-primary">
	 			<div class="panel-heading">Add New Breed</div>
	 			<div class="panel-body">
	 				<form method="post">
	 					<div class="form-group">
	 						<label class="control-label">Breed Name</label>
	 						<input type="text" name="breed" class="form-control" placeholder="Enter breed name">
	 					</div>

	 					<button class="btn btn-sm btn-default" type="submit" name="submit">Add</button>

	 					<?php 
                          if(isset($_POST['submit'])){
                          	$name = $_POST['breed'];

                          	$query = $db->query("INSERT INTO breed(name)VALUES('$name')");

                          	if($query){ ?>
                             <script>alert('Breed Added. Click OK to close dialogue.')</script>
                          	<?php 
                          	header('refresh: 3');
                            }
                          }
	 					?>
	 				</form>
	 			</div>
	 		</div>
	 	</div>
	 	 </div>
</div>

</div>

<?php include 'theme/foot.php'; ?>