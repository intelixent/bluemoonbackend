<div class="card">
          
          <div class="my_style card-body">
          <h4 align=center>Stock Report For - <?php echo $site_details['site_name'];?></h4>
          <h4 align=center>Month - <?php echo $month.'/'.$year;?>
        <a class="btn btn-sm btn-success" target="_blank" href="<?php echo base_url('Excel_class/counter_stock?site_id='.$site_id.'&month='.$month.'&year='.$year);?>"><i class="fa fa-download"></i> Download</a>
        </h4>
<div class="table-responsive m-t-40">
            <table  class="table table-bordered  myTable_2">
                <thead class="bg-dark text-white">
                  <tr>
                    <th>#</th>
                    <th>Product Name</th>
                    <th>UOM</th>
                    <th>Price</th>
                    <th>Opening</th>
                    <th>Received</th>
                    <th>Consumption</th>
                    <th>Closing</th>
                    
                  
                    
                  </tr>
                </thead>
                <tbody>
                  <?php 
                  $i=1;

                  $prev_month = str_pad($month - 1, 2 , "0", STR_PAD_LEFT);

                  $total_opening_stock_value = $total_current_stock_value = $total_closing_stock_value = $total_consumption_stock_value = 0;
                  foreach($list_products as $list_product):

                    $this->db->select('SUM(t1.quantity) as current_stock_count');
                    $this->db->from('counter_stock as t1');
                    $this->db->where(array("t1.pro_id"=>trim($list_product['sno']),"t1.site_id"=>trim($site_id),"t1.type"=>"Add"));
                    $this->db->where(array("MONTH(t1.created_at)"=>$month,"YEAR(t1.created_at) "=>$year));
                    $stock_list = $this->db->get()->row_array();

                    if($stock_list=="")
                    {
                        $current_stock = 0 ;
                    }
                    else
                    {
                        $current_stock = ($stock_list['current_stock_count']=="" ? 0 : $stock_list['current_stock_count']);
                    }

                   
                    $this->db->select('SUM(t1.quantity) as stock_count');
                    $this->db->from('counter_stock as t1');
                    $this->db->where(array("t1.pro_id"=>trim($list_product['sno']),"t1.site_id"=>trim($site_id),"t1.type"=>"Opening"));
                    $this->db->where(array("MONTH(t1.created_at) <"=>$month,"YEAR(t1.created_at) "=>$year));
                    $opening_stock_og = $this->db->get()->row_array();
//echo $this->db->last_query();
                   

                    if($opening_stock_og=="")
                    {
                        $opening_stock_sys = 0;
                    }
                    else
                    {
                        $opening_stock_sys = ($opening_stock_og['stock_count']=="" ? 0 : $opening_stock_og['stock_count']);
                    }


                    $this->db->select('SUM(t1.quantity) as stock_count');
                    $this->db->from('counter_stock as t1');
                    $this->db->where(array("t1.pro_id"=>trim($list_product['sno']),"t1.site_id"=>trim($site_id),"t1.type"=>"Add"));
                    $this->db->where(array("MONTH(t1.created_at) <"=>$month,"YEAR(t1.created_at) "=>$year));
                    $opening_stock_db = $this->db->get()->row_array();
//echo $this->db->last_query();
                   

                    if($opening_stock_db=="")
                    {
                        $opening_stock = 0;
                    }
                    else
                    {
                        $opening_stock = ($opening_stock_db['stock_count']=="" ? 0 : $opening_stock_db['stock_count']);
                    }

                    $this->db->select('SUM(t1.quantity) as stock_count');
                    $this->db->from('counter_stock as t1');
                    $this->db->where(array("t1.pro_id"=>trim($list_product['sno']),"t1.site_id"=>trim($site_id),"t1.type"=>"Remove"));
                    $this->db->where(array("t1.created_month <"=>$month,"t1.created_year "=>$year));
                    $opening_stock_db_1 = $this->db->get()->row_array();
//echo $this->db->last_query();
                   

                    if($opening_stock_db_1=="")
                    {
                        $opening_stock_c = 0;
                    }
                    else
                    {
                        $opening_stock_c = ($opening_stock_db_1['stock_count']=="" ? 0 : $opening_stock_db_1['stock_count']);
                    }

                    $opening_stock_f = (abs($opening_stock_sys)+abs($opening_stock))-abs($opening_stock_c);

                    $this->db->select('abs(SUM(t1.quantity)) as stock_count');
                    $this->db->from('counter_stock as t1');
                    $this->db->where(array("t1.pro_id"=>trim($list_product['sno']),"t1.site_id"=>trim($site_id),"t1.type"=>"Remove"));
                    $this->db->where(array("t1.created_month"=>$month,"t1.created_year"=>$year));
                    $consumption_stock_db = $this->db->get()->row_array();

                   // echo $this->db->last_query();

                    if($consumption_stock_db=="")
                    {
                        $consumption_stock = 0;
                    }
                    else
                    {
                        $consumption_stock = ($consumption_stock_db['stock_count']=="" ? 0 : $consumption_stock_db['stock_count']);
                    }



                   /* $this->db->select('SUM(t1.quantity) as stock_count');
                    $this->db->from('counter_stock as t1');
                    $this->db->where(array("t1.pro_id"=>trim($list_product['sno']),"t1.site_id"=>trim($site_id)));
                    $this->db->where(array("MONTH(t1.created_at)"=>$month,"YEAR(t1.created_at)"=>$year));
                    $closing_stock_db = $this->db->get()->row_array();

                    //echo $this->db->last_query();

                    if($closing_stock_db=="")
                    {
                        $closing_stock = 0;
                    }
                    else
                    {
                        $closing_stock = ($closing_stock_db['stock_count']=="" ? 0 : $closing_stock_db['stock_count']);
                    }*/

                  //  $opening_stock_f=$opening_stock_f+$list_product['opening_stock'];
                    
                    $closing_stock = ($opening_stock_f + $current_stock) - $consumption_stock;

                    $total_opening_stock_value+=round($opening_stock_f*$list_product['price'],2);
                    $total_current_stock_value+=round($current_stock*$list_product['price'],2);
                    $total_closing_stock_value+=round($closing_stock*$list_product['price'],2);
                    $total_consumption_stock_value+=round($consumption_stock*$list_product['price'],2);


                    ?>
                    <tr>
                      <td><?php echo $i;?></td>

                      <td>
                      <b>  <?php echo $list_product['pro_name'];?></b>
                    </td>

                    <td><?php echo $list_product['uom'];?></td>
                    <td><?php echo $list_product['price'];?></td>
                    <td><?php echo $opening_stock_f;?></td>
                    <td><?php echo $current_stock;?></td>
                    <td><?php echo $consumption_stock;?></td>
                    <td><?php echo $closing_stock;?></td>
                    
                    
                   
                      
                  </tr>
                    <?php $i++; endforeach;?>
                  
               </tbody>
              <tfoot class="bg-success text-white">
                <tr>
                  <td colspan="4">Total Stock Value: </td>
                  <td><?php echo $total_opening_stock_value;?></td>
                  <td><?php echo $total_current_stock_value;?></td>
                  <td><?php echo $total_consumption_stock_value;?></td>
                  <td><?php echo $total_closing_stock_value;?></td>
                </tr>
              </tfoot>

              </table>
            </div>
            </div>
            </div>