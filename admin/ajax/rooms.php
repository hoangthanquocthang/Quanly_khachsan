<?php 

  require('../inc/db_config.php');
  ob_start();
  require('../inc/essentials.php');

  adminLogin();
  ob_clean();
  ob_start();
  if(isset($_POST['add_room']))
  {
    $features = json_decode($_POST['features'], true);
    if(!is_array($features)) $features = array();
    else $features = array_map('intval', $features);
    
    $facilities = json_decode($_POST['facilities'], true);
    if(!is_array($facilities)) $facilities = array();
    else $facilities = array_map('intval', $facilities);

    $frm_data = filteration($_POST);
    $flag = 0;

    $q1 = "INSERT INTO `rooms` (`name`, `area`, `price`, `quantity`, `adult`, `children`, `description`, `floor`) VALUES (?,?,?,?,?,?,?,?)";
    $values = [$frm_data['name'],$frm_data['area'],$frm_data['price'],$frm_data['quantity'],$frm_data['adult'],$frm_data['children'],$frm_data['desc'],$frm_data['floor']];

    if(insert($q1,$values,'siiiiiis')){
      $flag = 1;
    }
    else{
      echo 0;   
      exit;
    }
    
    $room_id = mysqli_insert_id($con);

    // Nếu không lấy được ID phòng
    if(!$room_id){
      echo 0;
      exit;
    }

    $q2 = "INSERT INTO `room_facilities`(`room_id`, `facilities_id`) VALUES (?,?)";
    if($stmt = mysqli_prepare($con,$q2))
    {
      foreach($facilities as $f){
        if(!mysqli_stmt_bind_param($stmt,'ii',$room_id,$f)){
          $flag = 0;
          break;
        }
        if(!mysqli_stmt_execute($stmt)){
          $flag = 0;
          break;
        }
      }
      mysqli_stmt_close($stmt);
    }
    else{
      $flag = 0;
    }

    
    $q3 = "INSERT INTO `room_features`(`room_id`, `features_id`) VALUES (?,?)";
    if($stmt = mysqli_prepare($con,$q3))
    {
      foreach($features as $f){
        if(!mysqli_stmt_bind_param($stmt,'ii',$room_id,$f)){
          $flag = 0;
          break;
        }
        if(!mysqli_stmt_execute($stmt)){
          $flag = 0;
          break;
        }
      }
      mysqli_stmt_close($stmt);
    }
    else{
      $flag = 0;
    }
    
    if($flag){
      echo $room_id;
    }
    else{
      echo 0;
    }
    $items = json_decode($_POST['items'] ?? '[]', true);
    if(!is_array($items)) $items = [];
    else $items = array_map('intval', $items);

    $q4 = "INSERT INTO `room_items`(`room_id`, `item_id`) VALUES (?,?)";
    if($stmt = mysqli_prepare($con, $q4)) {
        foreach($items as $item) {
            mysqli_stmt_bind_param($stmt, 'ii', $room_id, $item);
            mysqli_stmt_execute($stmt);
        }
        mysqli_stmt_close($stmt);
    }
    exit;

  }

  if(isset($_POST['get_all_rooms']))
  {
    $res = select("SELECT * FROM `rooms` WHERE `removed`=?",[0],'i');
    $i=1;

    $data = "";

    while($row = mysqli_fetch_assoc($res))
    {
      if($row['status']==1){
        $status = "<button onclick='toggle_status($row[id],0)' class='btn btn-dark btn-sm shadow-none'>active</button>";
      }
      else{
        $status = "<button onclick='toggle_status($row[id],1)' class='btn btn-warning btn-sm shadow-none'>inactive</button>";
      }


      $data.="
        <tr class='align-middle'>
          <td>$i</td>
          <td>$row[name]</td>
          <td>$row[area] m2</td>
          <td>
            <span class='badge rounded-pill bg-light text-dark'>
              Adult: $row[adult]
            </span><br>
            <span class='badge rounded-pill bg-light text-dark'>
              Children: $row[children]
            </span>
          </td>
          <td>".number_format((float)$row['price'], 0, ',', '.')." VND</td>
          <td>$row[quantity]</td>
          <td>$status</td>
          <td>
            <button type='button' onclick='edit_details($row[id])' class='btn-custom btn-edit btn-sm' data-bs-toggle='modal' data-bs-target='#edit-room'>
              Sửa phòng
            </button>
            <button type='button' onclick=\"room_images($row[id],'$row[name]')\" class='btn-custom btn-images btn-sm' data-bs-toggle='modal' data-bs-target='#room-images'>
              Thêm ảnh
            </button>
            <button type='button' onclick='manage_room_numbers($row[id])' class='btn-custom btn-sm' style='background:#6f42c1;color:#fff;' data-bs-toggle='modal' data-bs-target='#room-numbers'>
                Số phòng
            </button>
            <button type='button' onclick='remove_room($row[id])' class='btn-custom btn-delete btn-sm'>
              Xóa phòng
            </button>
          </td>
        </tr>
      ";
      $i++;
    }

    echo $data;
  }

  if(isset($_POST['get_room']))
{
    $frm_data = filteration($_POST);

    $res1 = select("SELECT * FROM `rooms` WHERE `id`=?", [$frm_data['get_room']], 'i');
    $res2 = select("SELECT * FROM `room_features` WHERE `room_id`=?", [$frm_data['get_room']], 'i');
    $res3 = select("SELECT * FROM `room_facilities` WHERE `room_id`=?", [$frm_data['get_room']], 'i');
    $res4 = select("SELECT * FROM `room_items` WHERE `room_id`=?", [$frm_data['get_room']], 'i');

    $roomdata = mysqli_fetch_assoc($res1);
    $features = [];
    $facilities = [];
    $items = [];

    while($row = mysqli_fetch_assoc($res2)) array_push($features, $row['features_id']);
    while($row = mysqli_fetch_assoc($res3)) array_push($facilities, $row['facilities_id']);
    while($row = mysqli_fetch_assoc($res4)) array_push($items, $row['item_id']);

    echo json_encode(["roomdata" => $roomdata, "features" => $features, "facilities" => $facilities, "items" => $items]);
    exit;
}

  if(isset($_POST['edit_room']))
  {
    $features = json_decode($_POST['features'] ?? '[]', true);
    $facilities = json_decode($_POST['facilities'] ?? '[]', true);

    if(!is_array($features)) $features = array();
    else $features = array_map('intval', $features);

    if(!is_array($facilities)) $facilities = array();
    else $facilities = array_map('intval', $facilities);

    $frm_data = filteration($_POST);
    $r_id = intval($frm_data['room_id']);
    $flag = 1;

    $room_check = select("SELECT `id` FROM `rooms` WHERE `id`=? AND `removed`=?", [$r_id,0], 'ii');
    if(mysqli_num_rows($room_check) == 0){
      echo 0;
      exit;
    }

    $q1 = "UPDATE `rooms` SET `name`=?,`area`=?,`price`=?,`quantity`=?,
      `adult`=?,`children`=?,`description`=?,`floor`=? WHERE `id`=?";
    $values = [$frm_data['name'],$frm_data['area'],$frm_data['price'],$frm_data['quantity'],$frm_data['adult'],$frm_data['children'],$frm_data['desc'],$frm_data['floor'],$r_id];
    update($q1,$values,'siiiiiisi');

    delete("DELETE FROM `room_features` WHERE `room_id`=?", [$r_id],'i');
    delete("DELETE FROM `room_facilities` WHERE `room_id`=?", [$r_id],'i');
    $items = json_decode($_POST['items'] ?? '[]', true);
    if(!is_array($items)) $items = [];
    else $items = array_map('intval', $items);

    $q4 = "INSERT INTO `room_items`(`room_id`, `item_id`) VALUES (?,?)";
    if($stmt = mysqli_prepare($con, $q4)) {
        foreach($items as $item) {
            mysqli_stmt_bind_param($stmt, 'ii', $r_id, $item);
            mysqli_stmt_execute($stmt);
        }
        mysqli_stmt_close($stmt);
    }
    $q2 = "INSERT INTO `room_facilities`(`room_id`, `facilities_id`) VALUES (?,?)";
    if($stmt = mysqli_prepare($con,$q2)){
      foreach($facilities as $f){
        if(!mysqli_stmt_bind_param($stmt,'ii',$r_id,$f) || !mysqli_stmt_execute($stmt)){
          $flag = 0;
          break;
        }
      }
      mysqli_stmt_close($stmt);
    }
    else{
      $flag = 0;
    }

    if($flag){
      $q3 = "INSERT INTO `room_features`(`room_id`, `features_id`) VALUES (?,?)";
      if($stmt = mysqli_prepare($con,$q3)){
        foreach($features as $f){
          if(!mysqli_stmt_bind_param($stmt,'ii',$r_id,$f) || !mysqli_stmt_execute($stmt)){
            $flag = 0;
            break;
          }
        }
        mysqli_stmt_close($stmt);
      }
      else{
        $flag = 0;
      }
    }

    echo $flag ? 1 : 0;
    exit;

      // SỬA TẠI ĐÂY: Loại bỏ hàm filteration bọc ngoài json_decode
      $features = json_decode($_POST['features'] ?? '[]', true);
      $facilities = json_decode($_POST['facilities'] ?? '[]', true);

      if(!is_array($features)) $features = array();
      else $features = array_map('intval', $features);

      if(!is_array($facilities)) $facilities = array();
      else $facilities = array_map('intval', $facilities);

      $frm_data = filteration($_POST);
      $flag = 1;
      $r_id = intval($frm_data['room_id']);

      $room_check = select("SELECT `id` FROM `rooms` WHERE `id`=? AND `removed`=?", [$r_id,0], 'ii');
      if(mysqli_num_rows($room_check) == 0){
        echo 0;
        exit;
      }

      $q1 = "UPDATE `rooms` SET `name`=?,`area`=?,`price`=?,`quantity`=?,
        `adult`=?,`children`=?,`description`=? WHERE `id`=?";
      $values = [$frm_data['name'],$frm_data['area'],$frm_data['price'],$frm_data['quantity'],$frm_data['adult'],$frm_data['children'],$frm_data['desc'],$r_id];
      
      update($q1,$values,'siiiiisi');

      // Xóa dữ liệu cũ
      delete("DELETE FROM `room_features` WHERE `room_id`=?", [$r_id],'i');
      delete("DELETE FROM `room_facilities` WHERE `room_id`=?", [$r_id],'i');

 // Gán ID phòng ra một biến độc lập trước khi chạy vòng lặp
    $r_id = intval($r_id); 

    // Chèn lại Facilities mới
    $q2 = "INSERT INTO `room_facilities`(`room_id`, `facilities_id`) VALUES (?,?)";
    if($stmt = mysqli_prepare($con,$q2))
    {
      foreach($facilities as $f){
        mysqli_stmt_bind_param($stmt,'ii',$r_id,$f); // Dùng biến $r_id ở đây
        mysqli_stmt_execute($stmt);
      }
      mysqli_stmt_close($stmt);
    }

    // Chèn lại Features mới
    $q3 = "INSERT INTO `room_features`(`room_id`, `features_id`) VALUES (?,?)";
    if($stmt = mysqli_prepare($con,$q3))
    {
      foreach($features as $f){
        mysqli_stmt_bind_param($stmt,'ii',$r_id,$f); // Dùng biến $r_id ở đây
        mysqli_stmt_execute($stmt);
      }
      mysqli_stmt_close($stmt);
    }
      
      echo 1; // Trả về 1 để JS biết đã thành công
  }

  if(isset($_POST['toggle_status']))
  {
    $frm_data = filteration($_POST);

    $q = "UPDATE `rooms` SET `status`=? WHERE `id`=?";
    $v = [$frm_data['value'],$frm_data['toggle_status']];

    if(update($q,$v,'ii')){
      echo 1;
    }
    else{
      echo 0;
    }
  }

  if(isset($_POST['add_image']))
  {
    $frm_data = filteration($_POST);

    $img_r = uploadImage($_FILES['image'],ROOMS_FOLDER);

    if($img_r == 'inv_img'){
      echo $img_r;
    }
    else if($img_r == 'inv_size'){
      echo $img_r;
    }
    else if($img_r == 'upd_failed'){
      echo $img_r;
    }
    else{
      // If no thumb exists for this room yet, make this the thumb
      $thumb_res = select("SELECT COUNT(*) AS cnt FROM `room_images` WHERE `room_id`=? AND `thumb`=?", [$frm_data['room_id'],1], 'ii');
      $thumb_row = mysqli_fetch_assoc($thumb_res);
      $thumb = 0;
      if(!$thumb_row || intval($thumb_row['cnt']) == 0) $thumb = 1;

      $q = "INSERT INTO `room_images`(`room_id`, `image`, `thumb`) VALUES (?,?,?)";
      $values = [$frm_data['room_id'],$img_r,$thumb];
      $res = insert($q,$values,'isi');
      echo $res;
    }
  }

  if(isset($_POST['replace_image']))
  {
    $frm_data = filteration($_POST);

    if(!isset($_FILES['image'])){
      echo 'upd_failed';
      exit;
    }

    // fetch existing record
    $pre_q = "SELECT * FROM `room_images` WHERE `sr_no`=? AND `room_id`=?";
    $pre_v = [$frm_data['image_id'],$frm_data['room_id']];
    $pre_res = select($pre_q,$pre_v,'ii');

    if(mysqli_num_rows($pre_res) == 0){
      echo 0; exit;
    }

    $old = mysqli_fetch_assoc($pre_res);

    $img_r = uploadImage($_FILES['image'],ROOMS_FOLDER);

    if($img_r == 'inv_img'){
      echo $img_r;
    }
    else if($img_r == 'inv_size'){
      echo $img_r;
    }
    else if($img_r == 'upd_failed'){
      echo $img_r;
    }
    else{
      $q = "UPDATE `room_images` SET `image`=? WHERE `sr_no`=? AND `room_id`=?";
      $v = [$img_r,$frm_data['image_id'],$frm_data['room_id']];
      $res = update($q,$v,'sii');
      if($res){
        // delete old file
        deleteImage($old['image'],ROOMS_FOLDER);
      }
      echo $res;
    }
  }

  if(isset($_POST['get_room_images']))
  {
    $frm_data = filteration($_POST);
    $res = select("SELECT * FROM `room_images` WHERE `room_id`=?",[$frm_data['get_room_images']],'i');

    while($row = mysqli_fetch_assoc($res))
    {
      $img_src = roomImagePath($row['image']);

      if($row['thumb']==1){
        $thumb_btn = "<span class='room-thumb-label'>Ảnh chính</span>";
      }
      else{
        $thumb_btn = "<button type='button' onclick='thumb_image($row[sr_no],$row[room_id])' class='btn btn-secondary shadow-none room-action-btn'>
          Chọn chính
        </button>";
      }

      echo<<<data
        <tr class='align-middle'>
          <td><img src='$img_src' class='room-image-thumb' alt='Room image'></td>
          <td>$thumb_btn</td>
          <td class='room-image-actions'>
            <input type="file" id="replace_input_$row[sr_no]" style="display:none" accept="image/*" onchange="replace_image(this,$row[sr_no],$row[room_id])">
            <button type="button" onclick="document.getElementById('replace_input_$row[sr_no]').click()" class="btn btn-secondary shadow-none me-1">Thay ảnh</button>
            <button type='button' onclick='rem_image($row[sr_no],$row[room_id])' class='btn btn-danger shadow-none'>
              <i class='bi bi-trash'></i>
            </button>
          </td>
        </tr>
data;
    }

  }

  if(isset($_POST['rem_image']))
  {
    $frm_data = filteration($_POST);

    $values = [$frm_data['image_id'],$frm_data['room_id']];

    $pre_q = "SELECT * FROM `room_images` WHERE `sr_no`=? AND `room_id`=?";
    $res = select($pre_q,$values,'ii');

    if(mysqli_num_rows($res) == 0){
      echo 0;
      exit;
    }

    $img = mysqli_fetch_assoc($res);

    if(deleteImage($img['image'],ROOMS_FOLDER)){
      $q = "DELETE FROM `room_images` WHERE `sr_no`=? AND `room_id`=?";
      $res = delete($q,$values,'ii');
      echo $res;
    }
    else{
      echo 0;
    }

  }

  if(isset($_POST['thumb_image']))
  {
    $frm_data = filteration($_POST);

    $pre_q = "UPDATE `room_images` SET `thumb`=? WHERE `room_id`=?";
    $pre_v = [0,$frm_data['room_id']];
    $pre_res = update($pre_q,$pre_v,'ii');

    $q = "UPDATE `room_images` SET `thumb`=? WHERE `sr_no`=? AND `room_id`=?";
    $v = [1,$frm_data['image_id'],$frm_data['room_id']];
    $res = update($q,$v,'iii');

    echo $res;

  }

  if(isset($_POST['remove_room']))
  {
    $frm_data = filteration($_POST);

    $res1 = select("SELECT * FROM `room_images` WHERE `room_id`=?",[$frm_data['room_id']],'i');

    while($row = mysqli_fetch_assoc($res1)){
      deleteImage($row['image'],ROOMS_FOLDER);
    }

    $res2 = delete("DELETE FROM `room_images` WHERE `room_id`=?",[$frm_data['room_id']],'i');
    $res3 = delete("DELETE FROM `room_features` WHERE `room_id`=?",[$frm_data['room_id']],'i');
    $res4 = delete("DELETE FROM `room_facilities` WHERE `room_id`=?",[$frm_data['room_id']],'i');
    $res5 = update("UPDATE `rooms` SET `removed`=? WHERE `id`=?",[1,$frm_data['room_id']],'ii');

    if($res2 || $res3 || $res4 || $res5){
      echo 1;
    }
    else{
      echo 0;
    }

  }
  if(isset($_POST['get_room_numbers'])) {
    $room_id = intval($_POST['get_room_numbers']);
    $res = mysqli_query($con, "SELECT * FROM `room_numbers` WHERE `room_id`=$room_id ORDER BY `room_no` ASC");
    $data = "";
    $i = 1;
    while($row = mysqli_fetch_assoc($res)) {
        $s = intval($row['status']);
        if($s == 1) {
            $status_badge = "<span class='badge bg-success'>Có thể sử dụng</span>";
            $toggle_btn  = "<button class='btn btn-sm btn-secondary me-1' style='font-size:12px;' onclick='toggle_room_number($row[id], 2)'>Đang dọn</button>"
                         . "<button class='btn btn-sm btn-warning' style='font-size:12px;' onclick='toggle_room_number($row[id], 0)'>Bảo dưỡng</button>";
        } elseif($s == 2) {
            $status_badge = "<span class='badge bg-info text-dark'>Đang dọn phòng</span>";
            $toggle_btn  = "<button class='btn btn-sm btn-success' style='font-size:12px;' onclick='toggle_room_number($row[id], 1)'>Dọn xong</button>";
        } else {
            $status_badge = "<span class='badge bg-danger'>Đang bảo dưỡng</span>";
            $toggle_btn  = "<button class='btn btn-sm btn-success' style='font-size:12px;' onclick='toggle_room_number($row[id], 1)'>Kích hoạt</button>";
        }
        $data .= "<tr>
            <td>$i</td>
            <td>$row[room_no]</td>
            <td>$status_badge</td>
            <td>$toggle_btn</td>
        </tr>";
        $i++;
    }
    echo $data ?: "<tr><td colspan='4'>Chưa có số phòng nào.</td></tr>";
    exit;
  }

  if(isset($_POST['toggle_room_number'])) {
    $id     = intval($_POST['id']);
    $status = intval($_POST['status']);
    $res = mysqli_query($con, "UPDATE `room_numbers` SET `status`=$status WHERE `id`=$id");

    // Nếu admin đánh dấu phòng về Có thể sử dụng (status=1),
    // đồng bộ cleaning_tasks còn pending/in_progress của phòng này thành done
    if ($status === 1) {
        $rno_row = mysqli_fetch_assoc(mysqli_query($con,
            "SELECT room_no FROM room_numbers WHERE id=$id LIMIT 1"));
        if ($rno_row && !empty($rno_row['room_no'])) {
            $rno = mysqli_real_escape_string($con, $rno_row['room_no']);
            mysqli_query($con,
                "UPDATE cleaning_tasks SET status='done', done_at=NOW()
                 WHERE room_no='$rno' AND status IN('pending','in_progress')");
        }
    }

    echo $res ? 1 : 0;
    exit;
  }
if(isset($_POST['add_room_number'])) {
    $room_id = intval($_POST['room_id']);
    $room_no = trim($_POST['room_no']);
    if($room_no === '') { echo 0; exit; }
    $res = mysqli_query($con, "INSERT INTO `room_numbers`(`room_id`,`room_no`) VALUES ($room_id,'".mysqli_real_escape_string($con,$room_no)."')");
    echo $res ? 1 : 0;
    exit;
}

if(isset($_POST['delete_room_number'])) {
    $id = intval($_POST['id']);
    $res = mysqli_query($con, "DELETE FROM `room_numbers` WHERE `id`=$id");
    echo $res ? 1 : 0;
    exit;
}
$output = ob_get_clean();
echo $output;
?>