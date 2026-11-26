<?php 
  ob_start();
  require('../inc/db_config.php');
  require('../inc/essentials.php');
  adminLogin();
  ob_clean();

  date_default_timezone_set("Asia/Kolkata");

  if(isset($_POST['get_bookings']))
  {
    $frm_data = filteration($_POST);

    $limit = 6;
    $page = $frm_data['page'];
    $start = ($page-1) * $limit;

    $query = "SELECT bo.*, bd.* FROM `booking_order` bo
    INNER JOIN `booking_details` bd ON bo.booking_id = bd.booking_id
    WHERE (bo.booking_status='booked' 
    OR bo.booking_status='checked_out'
    OR (bo.booking_status='cancelled' AND bo.refund=1)
    OR bo.booking_status='payment failed') 
    AND (bo.order_id LIKE ? OR bd.phonenum LIKE ? OR bd.user_name LIKE ?) 
    ORDER BY bo.booking_id DESC";

    $res = select($query,["%$frm_data[search]%","%$frm_data[search]%","%$frm_data[search]%"],'sss');
    
    $limit_query = $query ." LIMIT $start,$limit";
    $limit_res = select($limit_query,["%$frm_data[search]%","%$frm_data[search]%","%$frm_data[search]%"],'sss');

    $total_rows = mysqli_num_rows($res);

    if($total_rows==0){
      $output = json_encode([
        "table_data"=>"<b>No Data Found!</b>",
        "pagination"=>''
      ]);
      echo $output;
      exit;
    }

    $i=$start+1;
    $table_data = "";

    while($data = mysqli_fetch_assoc($limit_res))
    {
      $date = date("d-m-Y",strtotime($data['datentime']));
      preg_match('/^(Phòng \w+)/u', $data['room_name'], $matches);
$room_type = $matches[1] ?? $data['room_name'];
      $checkin = date("d-m-Y",strtotime($data['check_in']));
      $checkout = date("d-m-Y",strtotime($data['check_out']));

      $status_map = [
        'booked'         => ['class'=>'booked',      'label'=>'Đã đặt'],
        'cancelled'      => ['class'=>'cancelled',   'label'=>'Đã huỷ'],
        'checked_in'     => ['class'=>'checked_in',  'label'=>'Đang ở'],
        'checked_out'    => ['class'=>'checked_out', 'label'=>'Đã trả phòng'],
        'payment failed' => ['class'=>'cancelled',   'label'=>'TT thất bại'],
      ];
      $status_info  = $status_map[$data['booking_status']] ?? ['class'=>'cancelled','label'=>$data['booking_status']];
      $status_class = $status_info['class'];
      $status_label = $status_info['label'];
      
      $table_data .="
        <tr>
          <td>$i</td>
          <td>
            <b>$data[user_name]</b><br>
            <small>$data[phonenum]</small><br>
            <small style='color:#B88B4A;'>$data[order_id]</small>
          </td>
          <td>$room_type</td>
          <td>$data[room_no]</td>
          <td>" . number_format($data['price'],0,',','.') . " VND</td>
          <td>" . number_format($data['trans_amt'],0,',','.') . " VND</td>
          <td>$date</td>
          <td>
            <span class='badge-status $status_class'>$status_label</span>
          </td>
          <td>
            <button type='button' onclick='download($data[booking_id])' class='btn-download'>
              Tải xuống
            </button>
          </td>
        </tr>
      ";

      $i++;
    }

    $pagination = "";

    if($total_rows>$limit)
    {
      $total_pages = ceil($total_rows/$limit); 

      if($page!=1){
        $pagination .="<li class='page-item'>
          <button onclick='change_page(1)' class='page-link'>Đầu</button>
        </li>";
      }

      $disabled = ($page==1) ? "disabled" : "";
      $prev= $page-1;
      $pagination .="<li class='page-item $disabled'>
        <button onclick='change_page($prev)' class='page-link'>Trước</button>
      </li>";

      $disabled = ($page==$total_pages) ? "disabled" : "";
      $next = $page+1;
      $pagination .="<li class='page-item $disabled'>
        <button onclick='change_page($next)' class='page-link'>Tiếp</button>
      </li>";

      if($page!=$total_pages){
        $pagination .="<li class='page-item'>
          <button onclick='change_page($total_pages)' class='page-link'>Cuối</button>
        </li>";
      }
    }

    $output = json_encode([
      "table_data"=>$table_data,
      "pagination"=>$pagination
    ]);

    echo $output;
  }

?>