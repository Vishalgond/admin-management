<?php include('./header.php'); ?>


<div class="content-wrapper" style="min-height: 1524.44px;">
<script language="javascript" type="text/javascript">
    function filter(element) {
        var value = $(element).val();
        var search='';
		value=(value.toUpperCase());
        $("#theList > li").each(function() {
            if ($(this).text().toUpperCase().search(value) > -1) {
                $(this).show();
            }
            else {
                $(this).hide();
            }
        });
    }
</script>

<script src="https://cdn.ckeditor.com/4.10.1/standard/ckeditor.js"></script>
	<section class="content-header">
      <h1>
        Set / View Grade Detail
        <small> Edit Grade Parameter</small>
      </h1>
    </section>

    <!-- Main content -->
    <section class="contentpc">
      <div class="row">
		<div class="col-sm-12">
          <!-- Horizontal Form -->
          <div class="box box-info">
            <div class="box-header with-border">
              
            </div>
            <!-- /.box-header -->
            <!-- form start -->
                        <form class="form-horizontal" method="post" enctype="multipart/form-data">
	        	<table class="table table-stripped">	
	            <tbody><tr><td><input type="number" step=".01" min="0" class="form-control text-center" name="key[]" value="90"></td><td> &gt;= </td><td><input type="text" class="form-control text-center" name="value[]" value="A1"></td></tr><tr><td><input type="number" step=".01" min="0" class="form-control text-center" name="key[]" value="80"></td><td> &gt;= </td><td><input type="text" class="form-control text-center" name="value[]" value="A2"></td></tr><tr><td><input type="number" step=".01" min="0" class="form-control text-center" name="key[]" value="70"></td><td> &gt;= </td><td><input type="text" class="form-control text-center" name="value[]" value="B1"></td></tr><tr><td><input type="number" step=".01" min="0" class="form-control text-center" name="key[]" value="60"></td><td> &gt;= </td><td><input type="text" class="form-control text-center" name="value[]" value="B2"></td></tr><tr><td><input type="number" step=".01" min="0" class="form-control text-center" name="key[]" value="50"></td><td> &gt;= </td><td><input type="text" class="form-control text-center" name="value[]" value="C1"></td></tr><tr><td><input type="number" step=".01" min="0" class="form-control text-center" name="key[]" value="40"></td><td> &gt;= </td><td><input type="text" class="form-control text-center" name="value[]" value="C2"></td></tr><tr><td><input type="number" step=".01" min="0" class="form-control text-center" name="key[]" value="33"></td><td> &gt;= </td><td><input type="text" class="form-control text-center" name="value[]" value="D"></td></tr><tr><td><input type="number" step=".01" min="0" class="form-control text-center" name="key[]" value="0"></td><td> &gt;= </td><td><input type="text" class="form-control text-center" name="value[]" value="E"></td></tr><tr><td><input type="number" step=".01" min="0" class="form-control text-center" name="key[]"></td><td> &gt;= </td><td><input type="text" class="form-control text-center" name="value[]"></td></tr><tr><td><input type="number" step=".01" min="0" class="form-control text-center" name="key[]"></td><td> &gt;= </td><td><input type="text" class="form-control text-center" name="value[]"></td></tr><tr><td><input type="number" step=".01" min="0" class="form-control text-center" name="key[]"></td><td> &gt;= </td><td><input type="text" class="form-control text-center" name="value[]"></td></tr><tr><td><input type="number" step=".01" min="0" class="form-control text-center" name="key[]"></td><td> &gt;= </td><td><input type="text" class="form-control text-center" name="value[]"></td></tr><tr><td><input type="number" step=".01" min="0" class="form-control text-center" name="key[]"></td><td> &gt;= </td><td><input type="text" class="form-control text-center" name="value[]"></td></tr><tr><td><input type="number" step=".01" min="0" class="form-control text-center" name="key[]"></td><td> &gt;= </td><td><input type="text" class="form-control text-center" name="value[]"></td></tr><tr><td><input type="number" step=".01" min="0" class="form-control text-center" name="key[]"></td><td> &gt;= </td><td><input type="text" class="form-control text-center" name="value[]"></td></tr>	      		<tr><td colspan="2"><input type="checkbox" name="updateDivision" required=""> Confirm.... Change the grade</td><td><input type="submit" class="btn btn-danger form-control" value="Update Grade Parameter"></td></tr>
	          </tbody></table>
          
          </form>
          
          </div>
          <!-- /.box -->
          
        </div>
        <!--/.col (right) -->
      </div>
      <!-- /.row -->
    </section>
		
	
<script>
					
	CKEDITOR.replace("textContent");
</script>
				</div>

<?php include('./footer.php'); ?>