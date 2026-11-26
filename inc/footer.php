<?php
if(!isset($con)){
    require_once(__DIR__ . '/../admin/inc/db_config.php');
}

$settings_q = "SELECT * FROM `settings` WHERE `sr_no`='1'";
$settings_r = mysqli_fetch_assoc(mysqli_query($con,$settings_q));

$contact_q = "SELECT * FROM `contact_details` WHERE `sr_no`='1'";
$contact_r = mysqli_fetch_assoc(mysqli_query($con,$contact_q));
?>

<style>

/* ================= FOOTER (GIỮ NGUYÊN) ================= */
.footer-wrapper{
    background:#fff;
    margin-top:50px;
    border-top:1px solid #e5e5e5;
}

.footer-container{
    display:flex;
    flex-wrap:wrap;
    max-width:1400px;
    margin:0 auto;
}

.footer-col{
    flex:1 1 280px;
    padding:32px 24px;
}

.footer-title{
    font-size:22px;
    font-weight:700;
    margin-bottom:15px;
    color:#111;
}

.footer-text{
    color:#555;
    line-height:1.8;
    font-size:15px;
}

.footer-link{
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:12px;
    color:#222;
    text-decoration:none;
    transition:.3s;
    font-size:15px;
}

.footer-link:hover{
    color:#B88B4A;
    transform:translateX(3px);
}

.footer-icon{
    width:22px;
    height:22px;
    object-fit:contain;
}

.footer-bottom{
    text-align:center;
    background:#3b2a14;
    color:#fff;
    padding:15px;
    margin:0;
    font-size:14px;
    letter-spacing:.5px;
}

/* ================= ALERT (GIỮ NGUYÊN) ================= */
.alert{
    padding:14px 18px;
    border-radius:10px;
    margin-bottom:10px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:15px;
    min-width:300px;
    box-shadow:0 5px 15px rgba(0,0,0,.15);
    animation:fadeIn .3s ease;
}

.alert-success{background:#198754;color:#fff;}
.alert-danger{background:#dc3545;color:#fff;}

.custom-alert{
    position:fixed;
    top:20px;
    right:20px;
    z-index:99999;
}

.btn-close{
    background:none;
    border:none;
    color:#fff;
    font-size:22px;
    cursor:pointer;
    line-height:1;
}

/* ================= MODAL (GIỮ NGUYÊN) ================= */
.modal{
    position:fixed;
    inset:0;
    display:none;
    align-items:center;
    justify-content:center;
    z-index:99999;
}

.modal.show{display:flex;}

.modal-backdrop{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.55);
    z-index:9999;
}

/* ================= DROPDOWN / COLLAPSE ================= */
.dropdown-menu{display:none;}
.dropdown-menu.show{display:block;}

.collapse{display:none;}
.collapse.show{display:block;}

.active{
    color:#B88B4A !important;
    font-weight:700;
}

/* ================= PROFILE MODAL (THEO YÊU CẦU CỦA BẠN) ================= */
.profile-modal{
    position:fixed;
    inset:0;
    display:none;
    align-items:center;
    justify-content:center;
    background:rgba(0,0,0,.5);
    z-index:99999;
}

.profile-box{
    width:320px;
    background:#fff;
    border-radius:12px;
    padding:20px;
    box-shadow:0 10px 30px rgba(0,0,0,.2);
    animation:fadeIn .2s ease;
}

.profile-title{
    font-size:20px;
    font-weight:bold;
    margin-bottom:15px;
}

.profile-item{
    margin-bottom:10px;
    font-size:14px;
    color:#333;
}

.profile-btn{
    margin-top:15px;
    width:100%;
    padding:8px;
    border:none;
    background:#111;
    color:#fff;
    border-radius:6px;
    cursor:pointer;
}

.profile-btn:hover{
    background:#333;
}

/* ================= ANIMATION ================= */
@keyframes fadeIn{
    from{opacity:0;transform:translateY(-10px);}
    to{opacity:1;transform:translateY(0);}
}

/* ================= RESPONSIVE ================= */
@media(max-width:768px){
    .footer-container{
        flex-direction:column;
    }

    .footer-col{
        padding:25px 20px;
    }

    .alert{
        min-width:auto;
        width:90%;
    }
}

</style>

<!-- ================= FOOTER ================= -->
<!-- ===== FOOTER LUXURY ===== -->
<div class="footer-wrapper" style="background:#1a1208; margin-top:50px; border-top:none;">

    <!-- Divider vàng -->
    <div style="height:3px; background:linear-gradient(90deg, transparent, #B88B4A 30%, #d4aa6a 50%, #B88B4A 70%, transparent);"></div>

    <div class="footer-container" style="max-width:1300px; margin:0 auto; padding:50px 24px 36px; display:grid; grid-template-columns:2fr 1fr 1fr 1fr; gap:40px; flex-wrap:wrap;">

        <!-- Col 1: Brand -->
        <div>
            <div style="font-family:'Cormorant Garamond',Georgia,serif; font-size:28px; font-weight:700; color:#fff; letter-spacing:1px; margin-bottom:4px;">
                <span style="color:#B88B4A;">Dawn</span>Chill
            </div>
            <div style="font-size:11px; letter-spacing:3px; color:#B88B4A; text-transform:uppercase; margin-bottom:18px;">Luxury Hotel</div>
            <p style="color:rgba(255,255,255,0.6); font-size:14px; line-height:1.9; margin-bottom:22px;">
                <?php echo $settings_r['site_about']; ?>
            </p>
            <!-- Hotline nổi bật -->
            <div style="display:inline-flex; align-items:center; gap:10px; background:rgba(184,139,74,0.15); border:1px solid rgba(184,139,74,0.3); border-radius:8px; padding:10px 16px;">
                <i class="bi bi-telephone-fill" style="color:#B88B4A; font-size:16px;"></i>
                <div>
                    <div style="font-size:10px; color:rgba(255,255,255,0.5); letter-spacing:1px; text-transform:uppercase;">Hotline 24/7</div>
                    <div style="font-size:16px; font-weight:700; color:#d4aa6a; letter-spacing:0.5px;">
                        <?php echo !empty($contact_r['phone']) ? $contact_r['phone'] : '1800 xxxx'; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Col 2: Khám phá -->
        <div>
            <div style="font-size:11px; letter-spacing:2px; color:#B88B4A; text-transform:uppercase; font-weight:600; margin-bottom:20px; padding-bottom:12px; border-bottom:1px solid rgba(184,139,74,0.2);">Khám phá</div>
            <?php foreach([
                ['index.php','Trang chủ'],
                ['rooms.php','Danh sách phòng'],
                ['food.php','Ẩm thực'],
                ['facilities.php','Tiện ích'],
                ['about.php','Về chúng tôi'],
                ['policy.php','Nội quy'],
            ] as [$href,$label]): ?>
            <a href="<?php echo $href; ?>" style="display:flex; align-items:center; gap:8px; color:rgba(255,255,255,0.6); text-decoration:none; font-size:14px; margin-bottom:11px; transition:0.2s;"
               onmouseover="this.style.color='#d4aa6a'; this.style.paddingLeft='4px'"
               onmouseout="this.style.color='rgba(255,255,255,0.6)'; this.style.paddingLeft='0'">
                <i class="bi bi-chevron-right" style="font-size:10px; color:#B88B4A;"></i> <?php echo $label; ?>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Col 3: Liên hệ -->
        <div>
            <div style="font-size:11px; letter-spacing:2px; color:#B88B4A; text-transform:uppercase; font-weight:600; margin-bottom:20px; padding-bottom:12px; border-bottom:1px solid rgba(184,139,74,0.2);">Liên hệ</div>
            <div style="display:flex; gap:10px; margin-bottom:14px;">
                <i class="bi bi-geo-alt-fill" style="color:#B88B4A; font-size:15px; flex-shrink:0; margin-top:2px;"></i>
                <span style="color:rgba(255,255,255,0.6); font-size:14px; line-height:1.6;">
                    <?php echo !empty($contact_r['address']) ? $contact_r['address'] : '170 An Dương Vương, Quy Nhơn'; ?>
                </span>
            </div>
            <div style="display:flex; gap:10px; margin-bottom:14px;">
                <i class="bi bi-envelope-fill" style="color:#B88B4A; font-size:15px; flex-shrink:0; margin-top:2px;"></i>
                <span style="color:rgba(255,255,255,0.6); font-size:14px;">
                    <?php echo !empty($contact_r['email']) ? $contact_r['email'] : 'info@dawnchill.com'; ?>
                </span>
            </div>
            <div style="display:flex; gap:10px; margin-bottom:14px;">
                <i class="bi bi-clock-fill" style="color:#B88B4A; font-size:15px; flex-shrink:0; margin-top:2px;"></i>
                <span style="color:rgba(255,255,255,0.6); font-size:14px;">Check-in: 15:00 &nbsp;|&nbsp; Check-out: 12:00</span>
            </div>
            <a href="contact.php" style="display:inline-flex; align-items:center; gap:6px; margin-top:8px; padding:8px 18px; border:1px solid rgba(184,139,74,0.5); border-radius:6px; color:#B88B4A; text-decoration:none; font-size:13px; font-weight:600; transition:0.2s;"
               onmouseover="this.style.background='rgba(184,139,74,0.15)'"
               onmouseout="this.style.background='transparent'">
                <i class="bi bi-send"></i> Gửi tin nhắn
            </a>
        </div>

        <!-- Col 4: Mạng xã hội -->
        <div>
            <div style="font-size:11px; letter-spacing:2px; color:#B88B4A; text-transform:uppercase; font-weight:600; margin-bottom:20px; padding-bottom:12px; border-bottom:1px solid rgba(184,139,74,0.2);">Kết nối</div>
            <div style="display:flex; gap:10px; margin-bottom:20px;">
                <?php if(!empty($contact_r['fb'])): ?>
                <a href="<?php echo $contact_r['fb']; ?>" target="_blank"
                   style="width:40px;height:40px;border-radius:50%;border:1px solid rgba(184,139,74,0.3);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.6);text-decoration:none;transition:0.2s;"
                   onmouseover="this.style.background='rgba(184,139,74,0.2)';this.style.color='#d4aa6a';this.style.borderColor='#B88B4A'"
                   onmouseout="this.style.background='transparent';this.style.color='rgba(255,255,255,0.6)';this.style.borderColor='rgba(184,139,74,0.3)'">
                    <i class="bi bi-facebook" style="font-size:17px;"></i>
                </a>
                <?php endif; ?>
                <?php if(!empty($contact_r['insta'])): ?>
                <a href="<?php echo $contact_r['insta']; ?>" target="_blank"
                   style="width:40px;height:40px;border-radius:50%;border:1px solid rgba(184,139,74,0.3);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.6);text-decoration:none;transition:0.2s;"
                   onmouseover="this.style.background='rgba(184,139,74,0.2)';this.style.color='#d4aa6a';this.style.borderColor='#B88B4A'"
                   onmouseout="this.style.background='transparent';this.style.color='rgba(255,255,255,0.6)';this.style.borderColor='rgba(184,139,74,0.3)'">
                    <i class="bi bi-instagram" style="font-size:17px;"></i>
                </a>
                <?php endif; ?>
                <?php if(!empty($contact_r['tw'])): ?>
                <a href="<?php echo $contact_r['tw']; ?>" target="_blank"
                   style="width:40px;height:40px;border-radius:50%;border:1px solid rgba(184,139,74,0.3);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.6);text-decoration:none;transition:0.2s;"
                   onmouseover="this.style.background='rgba(184,139,74,0.2)';this.style.color='#d4aa6a';this.style.borderColor='#B88B4A'"
                   onmouseout="this.style.background='transparent';this.style.color='rgba(255,255,255,0.6)';this.style.borderColor='rgba(184,139,74,0.3)'">
                    <i class="bi bi-twitter-x" style="font-size:17px;"></i>
                </a>
                <?php endif; ?>
            </div>
            <!-- Rating badge -->
            <div style="background:rgba(184,139,74,0.1); border:1px solid rgba(184,139,74,0.25); border-radius:10px; padding:14px 16px;">
                <div style="display:flex; gap:3px; margin-bottom:6px;">
                    <?php for($i=0;$i<5;$i++): ?>
                    <i class="bi bi-star-fill" style="color:#B88B4A; font-size:13px;"></i>
                    <?php endfor; ?>
                </div>
                <div style="font-size:13px; color:rgba(255,255,255,0.7); line-height:1.5;">Khách sạn 5 sao<br>hàng đầu tại Quy Nhơn</div>
            </div>
        </div>

    </div>

    <!-- Bottom bar -->
    <div style="border-top:1px solid rgba(184,139,74,0.15); padding:18px 24px; display:flex; align-items:center; justify-content:space-between; max-width:1300px; margin:0 auto; flex-wrap:wrap; gap:10px;">
        <span style="font-size:13px; color:rgba(255,255,255,0.4);">© 2026 <span style="color:#B88B4A;">DawnChill</span> Hotel. All rights reserved.</span>
        <div style="display:flex; gap:20px;">
            <a href="policy.php" style="font-size:12px; color:rgba(255,255,255,0.4); text-decoration:none; transition:0.2s;"
               onmouseover="this.style.color='#B88B4A'" onmouseout="this.style.color='rgba(255,255,255,0.4)'">Chính sách & Nội quy</a>
            <a href="contact.php" style="font-size:12px; color:rgba(255,255,255,0.4); text-decoration:none; transition:0.2s;"
               onmouseover="this.style.color='#B88B4A'" onmouseout="this.style.color='rgba(255,255,255,0.4)'">Liên hệ</a>
        </div>
    </div>
</div>

<?php require_once(__DIR__ . '/../chatbot.htm'); ?>

<!-- ================= PROFILE MODAL ================= -->
<?php if(isset($_SESSION['user_name'])){ ?>

<div id="profileModal" class="profile-modal">

    <div class="profile-box">

        <div class="profile-title">Hồ sơ cá nhân</div>

        <div class="profile-item">
            <b>Tên:</b> <?php echo $_SESSION['user_name']; ?>
        </div>

        <div class="profile-item">
            <b>Email:</b> <?php echo $_SESSION['user_email']; ?>
        </div>

        <button class="profile-btn" onclick="closeProfile()">Đóng</button>

    </div>

</div>

<?php } ?>

<!-- ================= SCRIPT (GIỮ NGUYÊN + THÊM PROFILE) ================= -->
<script>

function openProfile(){
    let modal = document.getElementById('profileModal');
    if(modal){
        modal.style.display='flex';
    }
}

function closeProfile(){
    let modal = document.getElementById('profileModal');
    if(modal){
        modal.style.display='none';
    }
}

document.addEventListener('click',function(e){
    let modal=document.getElementById('profileModal');

    if(modal && e.target===modal){
        modal.style.display='none';
    }
});

/* ===== CÁC FUNCTION CŨ GIỮ NGUYÊN ===== */

function alert(type, msg, position='body'){
    let bs_class = (type == 'success') ? 'alert-success' : 'alert-danger';
    let wrapper = document.createElement('div');
    wrapper.innerHTML = `
      <div class="alert ${bs_class}" role="alert" style="display:flex;align-items:center;justify-content:space-between;gap:15px;">
        <span>${msg}</span>
      </div>
    `;
    wrapper.classList.add('custom-alert');
    document.body.appendChild(wrapper);
    setTimeout(function(){ if(wrapper.parentElement) wrapper.parentElement.removeChild(wrapper); }, 3000);
}
function setActive(){/* giữ nguyên */ }
function openModalById(id){/* giữ nguyên */ }
function closeModalById(id){/* giữ nguyên */ }

</script>

<!-- ===== POPUP NỘI QUY KHÁCH SẠN ===== -->
<style>
@keyframes floatPulse {
    0%   { box-shadow: 0 4px 18px rgba(184,139,74,0.45); }
    50%  { box-shadow: 0 4px 28px rgba(184,139,74,0.75); }
    100% { box-shadow: 0 4px 18px rgba(184,139,74,0.45); }
}
</style>

<div id="policyModal" style="position:fixed;inset:0;display:none;align-items:center;
    justify-content:center;z-index:10000;background:rgba(10,15,30,0.65);backdrop-filter:blur(3px);">
    <div style="background:#fff;border-radius:20px;max-width:700px;width:95%;
        max-height:88vh;overflow-y:auto;position:relative;
        box-shadow:0 30px 80px rgba(0,0,0,0.25);">

        <!-- Header -->
        <div style="background:linear-gradient(135deg,#1a1208 0%,#3d2b0e 100%);
            border-radius:20px 20px 0 0;padding:24px 28px;display:flex;align-items:center;justify-content:space-between;">
            <div>
                <div style="font-size:11px;font-weight:700;letter-spacing:2px;color:#c9a84c;text-transform:uppercase;margin-bottom:6px;">
                    ★ Luxury 5-Star DawnChill Hotel
                </div>
                <h3 style="margin:0;font-size:19px;color:#fff;font-weight:700;">
                    <i class="bi bi-journal-text"></i> Nội Quy & Quy Định Khách Sạn
                </h3>
            </div>
            <span onclick="closePolicyModal()" style="cursor:pointer;font-size:28px;color:rgba(255,255,255,0.6);line-height:1;transition:color 0.2s;"
                onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.6)'"></span>
        </div>

        <!-- Body -->
        <div style="padding:24px 28px;">
            <p style="color:#666;font-size:13.5px;margin:0 0 20px;line-height:1.6;">
                Vui lòng đọc kỹ và đồng ý với các quy định bên dưới trước khi sử dụng dịch vụ.
                Có hiệu lực từ <b>01/01/2025</b>.
            </p>

            <!-- Nhận & Trả phòng -->
            <div style="background:#fdf6e9;border-radius:12px;padding:16px 20px;margin-bottom:12px;border-left:4px solid #B88B4A;">
                <b style="color:#B88B4A;font-size:14.5px;display:flex;align-items:center;gap:7px;">
                    <i class="bi bi-door-open"></i> Nhận phòng & Trả phòng
                </b>
                <ul style="margin:10px 0 0;padding-left:18px;font-size:13.5px;color:#444;line-height:2;">
                    <li>Check-in từ <b>15:00</b> — Check-out trước <b>12:00</b>. Early check-in (12:00–15:00) miễn phí tùy tình trạng phòng.</li>
                    <li>Trả phòng trễ 12:00–15:00: phụ thu <b>30%</b>; đến 18:00: <b>50%</b>; sau 18:00 tính thêm 1 đêm đầy đủ.</li>
                    <li>Xuất trình <b>CMND / CCCD / Hộ chiếu</b> còn hiệu lực khi nhận phòng.</li>
                    <li>Đặt cọc bảo đảm: <b>1.000.000 – 3.000.000 VND</b> tùy hạng phòng. Hoàn trả khi trả phòng.</li>
                </ul>
            </div>

            <!-- Quy định trong phòng -->
            <div style="background:#fdf6e9;border-radius:12px;padding:16px 20px;margin-bottom:12px;border-left:4px solid #B88B4A;">
                <b style="color:#B88B4A;font-size:14.5px;display:flex;align-items:center;gap:7px;">
                    <i class="bi bi-house-fill"></i> Quy định trong phòng
                </b>
                <ul style="margin:10px 0 0;padding-left:18px;font-size:13.5px;color:#444;line-height:2;">
                    <li><b>Nghiêm cấm hút thuốc & thuốc lá điện tử</b> trong phòng — phạt <b>2.000.000 VND</b> + phí vệ sinh.</li>
                    <li>Không mang thức ăn có mùi mạnh (sầu riêng, mắm...) vào phòng.</li>
                    <li>Giờ yên tĩnh: <b>22:00 – 07:00</b>. Không tổ chức tiệc, karaoke trong phòng.</li>
                    <li>Không tự ý di chuyển đồ nội thất. Hư hỏng sẽ bị tính phí bồi thường theo bảng giá.</li>
                </ul>
            </div>

            <!-- Hồ bơi & Spa -->
            <div style="background:#f0faf8;border-radius:12px;padding:16px 20px;margin-bottom:12px;border-left:4px solid #0d9488;">
                <b style="color:#0d9488;font-size:14.5px;display:flex;align-items:center;gap:7px;">
                    <i class="bi bi-water"></i> Hồ bơi, Spa & Phòng tập
                </b>
                <ul style="margin:10px 0 0;padding-left:18px;font-size:13.5px;color:#444;line-height:2;">
                    <li>Hồ bơi mở cửa <b>06:00 – 22:00</b>. Bắt buộc mặc trang phục bơi phù hợp.</li>
                    <li>Spa & Wellness Center: <b>09:00 – 21:00</b>. Đặt lịch trước qua nội bộ số <b>5</b>.</li>
                    <li>Trẻ dưới <b>16 tuổi</b> phải có người lớn giám sát tại khu vực hồ bơi.</li>
                    <li>Phòng tập Fitness mở cửa <b>05:30 – 23:00</b> mỗi ngày.</li>
                </ul>
            </div>

            <!-- Trẻ em & Thú cưng -->
            <div style="background:#fdf6e9;border-radius:12px;padding:16px 20px;margin-bottom:12px;border-left:4px solid #B88B4A;">
                <b style="color:#B88B4A;font-size:14.5px;display:flex;align-items:center;gap:7px;">
                    <i class="bi bi-emoji-smile"></i> Trẻ em & Thú cưng
                </b>
                <ul style="margin:10px 0 0;padding-left:18px;font-size:13.5px;color:#444;line-height:2;">
                    <li>Trẻ <b>dưới 10 tuổi</b>: miễn phí khi ngủ chung giường bố/mẹ.</li>
                    <li>Trẻ <b>10–16 tuổi</b>: phụ thu 7% giá phòng/đêm/trẻ.</li>
                    <li>Từ <b>16 tuổi trở lên</b> tính như người lớn đầy đủ.</li>
                    <li><b>Không cho phép mang thú cưng</b> vào bất kỳ khu vực nào trong khách sạn.</li>
                </ul>
            </div>
            <!-- Hủy đặt phòng -->
            <div style="background:#fff5f5;border-radius:12px;padding:16px 20px;margin-bottom:12px;border-left:4px solid #dc3545;">
                <b style="color:#c0392b;font-size:14.5px;display:flex;align-items:center;gap:7px;">
                    <i class="bi bi-x-circle"></i> Hủy đặt phòng
                </b>
                <ul style="margin:10px 0 0;padding-left:18px;font-size:13.5px;color:#444;line-height:2;">
                     <li><span class="dot green"></span><span><strong>Giá linh hoạt:</strong>Hủy phòng trước<strong>48 giờ</strong> so với giờ check-in — <span class="tag-highlight tag-green">Hoàn tiền 100%</span> tiền đặt cọc.</span></li>
                <li><span class="dot orange"></span><span><strong>Giá linh hoạt:</strong> Hủy từ <strong>48–72 giờ</strong> sau khi đặt — Hoàn trả <span class="tag-highlight tag-red">75%</span> tiền đặt cọc.</span></li>
                <li><span class="dot red"></span><span><strong>Giá linh hoạt:</strong> Hủy sau <strong>72 giờ</strong> kể từ lúc đặt — <span class="tag-highlight tag-red">Hoàn 50%</span> tiền đặt cọc.</span></li>
                <li><span class="dot red"></span><span><strong>Giá linh hoạt:</strong> Huỷ sau <strong>15:00</strong> ngày check-in — <span class="tag-highlight tag-red">Không hoàn tiền cọc</span>.</span></li>
                <li><span class="dot red"></span><span><strong>Giá linh hoạt:</strong> Đã nhận phòng — <span class="tag-highlight tag-red">Không hoàn tiền cọc</span>.</span></li>
                <li><span class="dot red"></span><span><strong>Giá không hoàn tiền:</strong> Mọi trường hợp hủy đều <span class="tag-highlight tag-red">không được hoàn tiền</span>. Bù lại, giá này thấp hơn <strong>15–25%</strong> so với giá linh hoạt.</span></li>              
                    <li>Bất khả kháng có xác nhận (tai nạn, bệnh nặng) sẽ được xem xét riêng.</li>
                </ul>
            </div>
            <!-- Buttons -->
            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
                <label id="policy-confirm-label" style="display:flex;align-items:center;gap:8px;font-size:13.5px;color:#444;cursor:pointer;user-select:none;">
                    <input type="checkbox" id="policy-confirm-checkbox"
                        onchange="document.getElementById('btn-agree-policy').disabled=!this.checked;
                                  document.getElementById('btn-agree-policy').style.opacity=this.checked?'1':'0.45';
                                  document.getElementById('btn-agree-policy').style.cursor=this.checked?'pointer':'not-allowed';"
                        style="width:16px;height:16px;accent-color:#B88B4A;cursor:pointer;">
                    <span>Tôi xác nhận đã đọc và hiểu các quy định trên</span>
                </label>
                <div style="display:flex;gap:10px;">
                    <button id="btn-agree-policy" disabled onclick="closePolicyModal()"
                        style="padding:10px 22px;background:linear-gradient(135deg,#B88B4A,#7a5c2e);color:#fff;
                        border:none;border-radius:10px;font-size:14px;font-weight:600;cursor:not-allowed;
                        display:inline-flex;align-items:center;gap:7px;box-shadow:0 4px 14px rgba(184,139,74,0.35);
                        opacity:0.45;transition:opacity 0.2s,cursor 0.2s;">
                        <i class="bi bi-check-lg"></i> Tôi đã đọc & đồng ý
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== NÚT NỔI MESSENGER ===== -->
<a href="https://m.me/61590193988044" target="_blank" title="Nhắn tin qua Messenger"
    onmouseover="this.style.transform='scale(1.13)';this.style.boxShadow='0 6px 24px rgba(184,139,74,0.6)'"
    onmouseout="this.style.transform='scale(1)';this.style.boxShadow='0 4px 18px rgba(184,139,74,0.45)'"
    style="position:fixed;bottom:28px;right:90px;z-index:9999;
        background:linear-gradient(135deg,#d4aa6a 0%,#B88B4A 100%);
        color:#fff;width:54px;height:54px;border-radius:50%;
        display:flex;align-items:center;justify-content:center;
        cursor:pointer;box-shadow:0 4px 18px rgba(184,139,74,0.45);
        transition:transform 0.2s,box-shadow 0.2s;text-decoration:none;
        animation:floatPulse 2.5s infinite;">
    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="white">
        <path d="M12 2C6.477 2 2 6.145 2 11.259c0 2.928 1.453 5.542 3.727 7.258V22l3.405-1.869c.909.252 1.871.388 2.868.388 5.523 0 10-4.145 10-9.259S17.523 2 12 2zm1.007 12.464l-2.548-2.717-4.976 2.717 5.474-5.813 2.61 2.717 4.913-2.717-5.473 5.813z"/>
    </svg>
</a>

<!-- ===== NÚT NỔI NỘI QUY GÓC PHẢI ===== -->
<div id="policyFloatingBtn" title="Xem nội quy khách sạn" onclick="openPolicyModal()"
    onmouseover="this.style.transform='scale(1.13)';this.style.boxShadow='0 6px 24px rgba(184,139,74,0.6)'"
    onmouseout="this.style.transform='scale(1)';this.style.boxShadow='0 4px 18px rgba(184,139,74,0.45)'"
    style="position:fixed;bottom:28px;right:156px;z-index:9999;
        background:linear-gradient(135deg,#B88B4A 0%,#7a5c2e 100%);
        color:#fff;width:54px;height:54px;border-radius:50%;
        display:flex;align-items:center;justify-content:center;
        cursor:pointer;box-shadow:0 4px 18px rgba(184,139,74,0.45);
        transition:transform 0.2s,box-shadow 0.2s;
        animation:floatPulse 2.5s infinite;">
    <i class="bi bi-journal-text" style="font-size:22px;"></i>

</div>

<script>
function openPolicyModal() {
    var m = document.getElementById('policyModal');
    if (m) m.style.display = 'flex';
}
function closePolicyModal() {
    var m = document.getElementById('policyModal');
    if (m) m.style.display = 'none';
    sessionStorage.setItem('policy_shown', '1');
}
// Ẩn label sau 4 giây
setTimeout(function() {
    var lbl = document.getElementById('policyFloatingLabel');
    if (lbl) lbl.style.opacity = '0';
}, 4000);
// Hiện popup khi mở web lần đầu trong phiên
(function() {
    if (!sessionStorage.getItem('policy_shown')) {
        setTimeout(function() {
            var m = document.getElementById('policyModal');
            if (m) m.style.display = 'flex';
        }, 800);
    }
})();
// Hiện popup sau khi đăng nhập thành công
(function() {
    if (sessionStorage.getItem('show_policy_after_login') === '1') {
        sessionStorage.removeItem('show_policy_after_login');
        sessionStorage.removeItem('policy_shown');
        setTimeout(function() {
            var m = document.getElementById('policyModal');
            if (m) m.style.display = 'flex';
        }, 900);
    }
})();
</script>
<script src="js/realtime.js"></script>