<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $pass = Hash::make('matkhau123');

        // 1. Tai khoan 4 vai tro
        DB::table('users')->insert([
            ['id' => 1, 'name' => 'Quản lý Rạp CI NÊ MA', 'email' => 'admin@cinemini.vn', 'password' => $pass, 'vai_tro' => 'quan_tri', 'so_dien_thoai' => '0905123456', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Nhân viên Soát vé Cửa 1', 'email' => 'soatve@cinemini.vn', 'password' => $pass, 'vai_tro' => 'nhan_vien_soat_ve', 'so_dien_thoai' => '0905999888', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Nguyễn Thị Lan', 'email' => 'lan@cinemini.vn', 'password' => $pass, 'vai_tro' => 'khach_hang', 'so_dien_thoai' => '0912345678', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'Ban Tổ Chức Rạp', 'email' => 'btc@cinemini.vn', 'password' => $pass, 'vai_tro' => 'ban_to_chuc', 'so_dien_thoai' => '0934567890', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 2. The loai
        DB::table('the_loai')->insert([
            ['id' => 1, 'ten' => 'Hành động & Lịch sử', 'slug' => 'hanh-dong', 'mo_ta' => 'Phim hành động kịch tính và sử thi'],
            ['id' => 2, 'ten' => 'Tâm lý & Tình cảm', 'slug' => 'tam-ly', 'mo_ta' => 'Phim tâm lý xã hội, gia đình và tình cảm'],
            ['id' => 3, 'ten' => 'Khoa học viễn tưởng', 'slug' => 'vien-tuong', 'mo_ta' => 'Khám phá không gian, tương lai và đa vũ trụ'],
            ['id' => 4, 'ten' => 'Hoạt hình', 'slug' => 'hoat-hinh', 'mo_ta' => 'Phim hoạt hình dành cho gia đình và thiếu nhi'],
            ['id' => 5, 'ten' => 'Kinh dị & Giật gân', 'slug' => 'kinh-di', 'mo_ta' => 'Phim kinh dị tâm linh và trinh thám giật gân'],
            ['id' => 6, 'ten' => 'Tài liệu nghệ thuật', 'slug' => 'tai-lieu', 'mo_ta' => 'Phim tài liệu và nghệ thuật'],
        ]);

        // 3. 30 Phim moi nhat + poster cuc bo img/
        $phims = array (
  0 => 
  array (
    'id' => 1,
    'the_loai_id' => 5,
    'ten' => 'Quân Cờ Cuối Cùng (The Final Piece) (JFF2026)',
    'dao_dien' => 'Tetsuya Shinohara',
    'dien_vien' => 'Ken Watanabe, Kentaro Sakaguchi',
    'thoi_luong' => 120,
    'do_tuoi' => 'T18',
    'ngay_khoi_chieu' => '2026-12-12',
    'poster' => 'img/quân cờ cuối cùng-1796208224781.avif',
    'mo_ta' => 'Một kỳ thủ shogi thiên tài bỗng vướng vào vòng xoáy của vụ án mạng hàng loạt khi những quân cờ đắt giá nhất lần lượt biến mất cùng nạn nhân. Thanh tra kỳ cựu buộc phải hợp tác với chàng kỳ thủ trẻ để lần theo dấu vết quá khứ bị che giấu suốt hai thập kỷ.

Phim ghi điểm nhờ nhịp điệu căng thẳng, những màn đấu trí nghẹt thở trên bàn cờ lẫn ngoài đời thực và diễn xuất nội tâm sâu sắc của Ken Watanabe. Phù hợp với khán giả yêu thích dòng phim hình sự trinh thám Nhật Bản chặt chẽ, nhiều cú lật bất ngờ.',
    'trang_thai' => 'dang_chieu',
  ),
  1 => 
  array (
    'id' => 2,
    'the_loai_id' => 2,
    'ten' => 'Bức Thư Tình Cuối Cùng (One Last Love Letter) (JFF2026)',
    'dao_dien' => 'Shunji Iwai',
    'dien_vien' => 'Suzu Hirose, Masaki Okada',
    'thoi_luong' => 115,
    'do_tuoi' => 'T13',
    'ngay_khoi_chieu' => '2026-12-12',
    'poster' => 'img/bức thư tình cuối cùng-1796208361066.avif',
    'mo_ta' => 'Sau sự ra đi đột ngột của người chị gái, cô em gái tình cờ phát hiện một xấp thư tay chưa từng được gửi đi, mở ra câu chuyện tình đầu trong trẻo nhưng đầy tiếc nuối từ thời trung học. Hành trình đi tìm người nhận thư đưa cô gặp lại những con người mang theo vết thương ký ức chưa lành.

Với màu phim dịu nhẹ đặc trưng của điện ảnh Nhật Bản và phần nhạc nền giàu cảm xúc, bộ phim mang đến trải nghiệm chữa lành nhẹ nhàng. Rất đáng xem cho những ai yêu thích phim tâm lý – lãng mạn sâu lắng.',
    'trang_thai' => 'dang_chieu',
  ),
  2 => 
  array (
    'id' => 3,
    'the_loai_id' => 1,
    'ten' => 'Sát Thủ Về Vườn (Sakamoto Days) (JFF2026)',
    'dao_dien' => 'Yuichi Fukuda',
    'dien_vien' => 'Ren Meguro, Fumiya Takahashi',
    'thoi_luong' => 118,
    'do_tuoi' => 'T16',
    'ngay_khoi_chieu' => '2026-12-12',
    'poster' => 'img/nssV1RhC66B6XKnvF3Tzxj40fcX.webp',
    'mo_ta' => 'Taro Sakamoto từng là sát thủ khét tiếng khiến cả thế giới ngầm khiếp sợ, nhưng vì tình yêu, anh quyết định giải nghệ, tăng cân và mở một tiệm tạp hóa bình yên bên vợ con. Thế nhưng, lệnh truy nã bất ngờ khiến hàng loạt sát thủ kéo đến phá rối cuộc sống thường nhật của anh.

Dù thân hình tròn trĩnh, Sakamoto vẫn giữ nguyên phản xạ siêu phàm và nguyên tắc "không giết người", tạo nên những pha hành động sáng tạo kết hợp hài hước duyên dáng. Lựa chọn giải trí cực đã cho fan hành động – hài.',
    'trang_thai' => 'dang_chieu',
  ),
  3 => 
  array (
    'id' => 4,
    'the_loai_id' => 2,
    'ten' => 'Khởi Nguyên Giáng Sinh',
    'dao_dien' => 'Đang cập nhật',
    'dien_vien' => 'Đang cập nhật',
    'thoi_luong' => 112,
    'do_tuoi' => 'T16',
    'ngay_khoi_chieu' => '2026-12-11',
    'poster' => 'img/khoi-nguon-giang-sinh-thumb.jpg@jpeg',
    'mo_ta' => 'Đêm Giáng Sinh tại một thị trấn phủ đầy tuyết trắng bỗng trở nên ngột ngạt khi một vị khách không mời xuất hiện tại bữa tiệc đoàn viên của gia đình danh giá. Từng mảnh ghép sự thật về vụ mất tích năm xưa dần lộ diện, đẩy tình thân vào thử thách khắc nghiệt giữa tha thứ và phán xét.

Phim kết hợp khéo léo chất hồi hộp tâm lý với không khí mùa lễ hội, giữ chân người xem đến phút chót nhờ bầu không khí bí ẩn và những xung đột gia đình chân thực.',
    'trang_thai' => 'dang_chieu',
  ),
  4 => 
  array (
    'id' => 5,
    'the_loai_id' => 1,
    'ten' => 'Phi Vụ Bông Tuyết Vàng',
    'dao_dien' => 'Đang cập nhật',
    'dien_vien' => 'Đang cập nhật',
    'thoi_luong' => 108,
    'do_tuoi' => 'T16',
    'ngay_khoi_chieu' => '2026-12-11',
    'poster' => 'img/phi-vu-500_1795749014281 (1).jpg',
    'mo_ta' => 'Khi món bảo vật mang tên "Bông Tuyết Vàng" bị đánh cắp ngay trước đêm hội cuối năm, một nhóm nhân vật bất đắc dĩ gồm ông bố vụng về và những người bạn lắm chiêu buộc phải hợp tác để truy tìm manh mối khắp thành phố.

Nhịp phim nhanh, nhiều pha rượt đuổi vui nhộn cùng mảng miếng hài hước duyên dáng và thông điệp ấm áp về gia đình. Phù hợp để đi xem cùng bạn bè hoặc người thân dịp cuối tuần.',
    'trang_thai' => 'dang_chieu',
  ),
  5 => 
  array (
    'id' => 6,
    'the_loai_id' => 5,
    'ten' => 'Đơn Hàng Ma Ám',
    'dao_dien' => 'Đang cập nhật',
    'dien_vien' => 'Đang cập nhật',
    'thoi_luong' => 102,
    'do_tuoi' => 'T18',
    'ngay_khoi_chieu' => '2026-12-11',
    'poster' => 'img/images.jpg',
    'mo_ta' => '"Đơn hàng 0 đồng từ người không hồn" — một cô gái trẻ nhận được kiện hàng lạ lúc nửa đêm dù không hề đặt mua. Kể từ khi mở hộp, hàng loạt hiện tượng kỳ quái, tiếng gõ cửa lúc 3 giờ sáng và bóng đen bí ẩn liên tục bủa vây căn hộ của cô.

Phim khai thác nỗi sợ gần gũi từ thói quen mua sắm online thường ngày, kết hợp âm thanh giật gân và tạo hình ám ảnh. Lựa chọn lý tưởng cho tín đồ kinh dị thích cảm giác thót tim.',
    'trang_thai' => 'dang_chieu',
  ),
  6 => 
  array (
    'id' => 7,
    'the_loai_id' => 2,
    'ten' => 'Người Một Nhà!',
    'dao_dien' => 'Ji-won Kang',
    'dien_vien' => 'Ryu Seung-ryong, Ha Ji-won, Kim Si-a, Kim Hae-sook',
    'thoi_luong' => 116,
    'do_tuoi' => 'T16',
    'ngay_khoi_chieu' => '2026-12-11',
    'poster' => 'img/933985376_2301467893964942_7221224477506578691_n.jpg',
    'mo_ta' => 'Trong mắt người đời, cô bé chỉ là một cá thể bình thường; nhưng với bố mẹ, con là cả thế giới. Khi biến cố bất ngờ ập xuống gia đình nhỏ, người cha do Ryu Seung-ryong thủ vai sẵn sàng đánh đổi tất cả để bảo vệ con gái mình trước áp lực xã hội và pháp luật.

Tác phẩm gia đình – tâm lý Hàn Quốc sở hữu kịch bản nhân văn cùng diễn xuất bùng nổ cảm xúc của dàn sao thực lực, hứa hẹn lấy nhiều nước mắt của khán giả.',
    'trang_thai' => 'dang_chieu',
  ),
  7 => 
  array (
    'id' => 8,
    'the_loai_id' => 3,
    'ten' => 'Uranus 2324 - Phiên Bản Đặc Biệt',
    'dao_dien' => 'Thanadol Nualsuth',
    'dien_vien' => 'Freen Sarocha, Becky Armstrong',
    'thoi_luong' => 135,
    'do_tuoi' => 'T18',
    'ngay_khoi_chieu' => '2026-12-11',
    'poster' => 'img/933341935_1363996999106639_3038526153545093770_n.jpg',
    'mo_ta' => 'Lin là nữ phi hành gia gặp sự cố mất liên lạc ngoài không gian sâu thẳm, còn Kath là thợ lặn tự do mang nỗi đau chia lìa. Giữa ranh giới sự sống và cái chết, cả hai bị cuốn qua nhiều dòng thời gian đa vũ trụ khác nhau để tìm cơ hội viết lại định mệnh.

Phiên bản đặc biệt chiếu rạp được bổ sung nhiều phân cảnh chưa từng công bố, hình ảnh vũ trụ – đại dương mãn nhãn và phản ứng hóa học đầy cảm xúc giữa Freen – Becky.',
    'trang_thai' => 'dang_chieu',
  ),
  8 => 
  array (
    'id' => 9,
    'the_loai_id' => 4,
    'ten' => 'Ma Pháp Thiếu Nữ Madoka ☆ Magica - Đêm Walpurgis Xoay Chuyển',
    'dao_dien' => 'Yukihiro Miyamoto',
    'dien_vien' => 'Aoi Yūki, Chiwa Saitō, Kaori Mizuhashi',
    'thoi_luong' => 110,
    'do_tuoi' => 'T13',
    'ngay_khoi_chieu' => '2026-12-11',
    'poster' => 'img/920291170_964886283108393_5855349257807201030_n.jpg',
    'mo_ta' => 'Tiếp nối trực tiếp cái kết gây chấn động của phần Rebellion, thế giới mới do Akemi Homura tạo ra bắt đầu rạn nứt khi ký ức về Ma Pháp Thiếu Nữ và Đêm Walpurgis trỗi dậy. Madoka cùng các đồng đội đứng trước lựa chọn thay đổi trật tự vũ trụ một lần nữa.

Hình ảnh siêu thực độc đáo của studio SHAFT kết hợp âm nhạc bi tráng của Yuki Kajiura tạo nên trải nghiệm anime điện ảnh đỉnh cao cho người hâm mộ lâu năm lẫn khán giả yêu thích giả tưởng.',
    'trang_thai' => 'dang_chieu',
  ),
  9 => 
  array (
    'id' => 10,
    'the_loai_id' => 4,
    'ten' => 'Pororo: Giải Cứu Lâu Đài Bánh Kẹo',
    'dao_dien' => 'Yoon Je-wan',
    'dien_vien' => 'Lee Sun, Lee Mi-ja',
    'thoi_luong' => 85,
    'do_tuoi' => 'P',
    'ngay_khoi_chieu' => '2026-12-11',
    'poster' => 'img/939743262_1176141955104996_2803952865368578644_n.jpg',
    'mo_ta' => 'Trong chuyến tham quan Vương quốc Bánh Kẹo ngọt ngào, chú chim cánh cụt nhỏ Pororo và nhóm bạn Loopy, Crong, Petty phát hiện phù thủy gian ác đang âm mưu biến toàn bộ lâu đài thành đá cứng. Cả nhóm phải vượt qua mê cung kẹo dẻo và hợp sức giải cứu vương quốc.

Thời lượng 85 phút gọn gàng, màu sắc tươi sáng, lời thoại dễ thương và bài học về tình bạn, rất phù hợp cho các gia đình có trẻ nhỏ.',
    'trang_thai' => 'dang_chieu',
  ),
  10 => 
  array (
    'id' => 11,
    'the_loai_id' => 5,
    'ten' => 'Con Mắt Thứ Ba',
    'dao_dien' => 'Đang cập nhật',
    'dien_vien' => 'Đang cập nhật',
    'thoi_luong' => 105,
    'do_tuoi' => 'T18',
    'ngay_khoi_chieu' => '2026-12-04',
    'poster' => 'img/con-mat-thu-ba-2_1795169213876.webp',
    'mo_ta' => 'Sau một vụ tai nạn nghiêm trọng, nhân vật chính tỉnh dậy với khả năng kỳ lạ: nhìn thấy những linh hồn vất vưởng và ký ức kinh hoàng còn sót lại tại các hiện trường chết chóc. Càng tìm cách chối bỏ, những bóng ma càng tiến sát hơn vào cuộc sống của anh.

Phim mang màu sắc u ám, tiết tấu dồn dập với nhiều cảnh hù dọa bất ngờ và câu chuyện bí ẩn về nguồn gốc "con mắt thứ ba".',
    'trang_thai' => 'dang_chieu',
  ),
  11 => 
  array (
    'id' => 12,
    'the_loai_id' => 2,
    'ten' => 'Bắt Cá Ba Tay',
    'dao_dien' => 'Như Trang',
    'dien_vien' => 'Thúy Ngân, Steven Nguyễn, Ngô Kiến Huy, Otis',
    'thoi_luong' => 110,
    'do_tuoi' => 'T16',
    'ngay_khoi_chieu' => '2026-12-04',
    'poster' => 'img/913214099_3381971305308605_1886253800984506248_n.jpg',
    'mo_ta' => '"Mang túi ba gang, bắt được ba chàng!" — Cô nàng cá tính bất ngờ rơi vào tình thế trớ trêu khi cùng lúc được ba chàng trai với ba tính cách hoàn toàn trái ngược theo đuổi. Hàng loạt màn chạm mặt oái oăm buộc cô phải đối diện với cảm xúc thật của bản thân.

Phim hài – tình cảm Việt Nam trẻ trung, nhịp điệu vui tươi cùng dàn diễn viên quen mặt mang đến tiếng cười nhẹ nhàng sau giờ làm.',
    'trang_thai' => 'dang_chieu',
  ),
  12 => 
  array (
    'id' => 13,
    'the_loai_id' => 4,
    'ten' => 'Wildwood: Lời Tiên Tri Của Khu Rừng',
    'dao_dien' => 'Travis Knight',
    'dien_vien' => 'Peyton Elizabeth Lee, Carey Mulligan, Mahershala Ali',
    'thoi_luong' => 114,
    'do_tuoi' => 'T13',
    'ngay_khoi_chieu' => '2026-12-04',
    'poster' => 'img/939721891_1681653000668130_8806631720274888157_n.jpg',
    'mo_ta' => 'Khi cậu em trai bé bỏng bị một đàn quạ bí ẩn bắt vào khu rừng cấm Wildwood ngoài rìa thành phố Portland, cô bé Prue cùng cậu bạn cùng lớp Curtis dấn thân vào vùng đất phép thuật chưa từng có người lớn đặt chân tới.

Được thực hiện bằng kỹ thuật hoạt hình stop-motion thủ công tinh xảo của xưởng Laika, phim mang đến thế giới cổ tích vừa kỳ ảo, vừa giàu chiều sâu phiêu lưu.',
    'trang_thai' => 'dang_chieu',
  ),
  13 => 
  array (
    'id' => 14,
    'the_loai_id' => 2,
    'ten' => 'Look Back: Liệu Ta Có Dám Nhìn Lại',
    'dao_dien' => 'Kiyotaka Oshiyama',
    'dien_vien' => 'Yuumi Kawai, Mizuki Yoshida',
    'thoi_luong' => 95,
    'do_tuoi' => 'T13',
    'ngay_khoi_chieu' => '2026-12-04',
    'poster' => 'img/vietnam-look-back-teaser-poster-27x40inch20240922151047.jpg',
    'mo_ta' => 'Fujino – cô học sinh tiểu học tự tin vào tài vẽ truyện tranh – bất ngờ gặp đối thủ là Kyomoto, cô bạn hướng nội sở hữu nét vẽ thiên tài. Từ sự ganh đua ban đầu, cả hai trở thành đôi bạn tri kỷ cùng nhau sáng tác manga cho đến khi bi kịch ập đến.

Chuyển thể từ tác phẩm nổi tiếng của Tatsuki Fujimoto, bộ phim ngắn gọn nhưng lay động mạnh mẽ về đam mê nghệ thuật và tình bạn.',
    'trang_thai' => 'dang_chieu',
  ),
  14 => 
  array (
    'id' => 15,
    'the_loai_id' => 1,
    'ten' => 'Túy Đao Độc Hành',
    'dao_dien' => 'Đang cập nhật',
    'dien_vien' => 'Tạ Miêu',
    'thoi_luong' => 122,
    'do_tuoi' => 'T18',
    'ngay_khoi_chieu' => '2026-12-04',
    'poster' => 'img/916585151_1440407787754411_8835204531284872048_n.jpg',
    'mo_ta' => '"Thù sâu chưa trả, đại ân chưa đền" — vị đao khách mù mang danh Túy Đao đơn độc bước vào chốn giang hồ đầy cạm bẫy để truy tìm kẻ đã sát hại sư môn. Trên hành trình đó, anh phải bảo vệ một cô gái trẻ nắm giữ bí mật triều đình.

Phim nổi bật với các pha đấu đao thực chiến mãn nhãn, góc quay chân thực và khí chất kiếm hiệp cổ điển đậm nét.',
    'trang_thai' => 'dang_chieu',
  ),
  15 => 
  array (
    'id' => 16,
    'the_loai_id' => 5,
    'ten' => 'Mẹ Mìn: Giao Kèo Với Quỷ',
    'dao_dien' => 'Jack Carry On',
    'dien_vien' => 'Minh Hằng, Khương Lê, Rima Thanh Vy, Nhật Kim Anh, Đại Nghĩa',
    'thoi_luong' => 109,
    'do_tuoi' => 'T18',
    'ngay_khoi_chieu' => '2026-12-02',
    'poster' => 'img/905985632_934312019617235_2326171768332217256_n.jpg',
    'mo_ta' => 'Lấy cảm hứng từ truyền thuyết dân gian về bóng ma "Mẹ Mìn" chuyên bắt cóc trẻ nhỏ, bộ phim theo chân một gia đình trẻ chuyển về vùng ngoại ô hẻo lánh và vô tình đánh thức lời nguyền từ bản giao kèo quỷ dữ năm xưa.

Sự góp mặt của Minh Hằng trong tạo hình ma mị cùng bối cảnh u tối, âm thanh rùng rợn tạo nên sức hút đặc biệt cho dòng phim kinh dị Việt.',
    'trang_thai' => 'dang_chieu',
  ),
  16 => 
  array (
    'id' => 17,
    'the_loai_id' => 4,
    'ten' => 'Hexed: Thế Giới Phép Thuật',
    'dao_dien' => 'Josie Trinidad, Jason Hand',
    'dien_vien' => 'Đang cập nhật',
    'thoi_luong' => 98,
    'do_tuoi' => 'P',
    'ngay_khoi_chieu' => '2026-11-27',
    'poster' => 'img/891808189_2630600577453377_269762799774855327_n.jpg',
    'mo_ta' => 'Từ hãng phim đứng sau Frozen và Zootopia: một cậu bé tuổi teen hậu đậu và người mẹ cầu toàn bất ngờ phát hiện phép thuật tiềm ẩn bên trong cậu. Cả hai bị cuốn vào thế giới kỳ ảo nơi phép thuật tự do phát triển, buộc hai mẹ con phải học cách thấu hiểu nhau để tìm đường về nhà.

Hình ảnh lung linh, giàu trí tưởng tượng và thông điệp gia đình gần gũi cho mọi lứa tuổi.',
    'trang_thai' => 'dang_chieu',
  ),
  17 => 
  array (
    'id' => 18,
    'the_loai_id' => 2,
    'ten' => 'Người, Tựa Một Vì Sao',
    'dao_dien' => 'Michihito Fujii',
    'dien_vien' => 'Ryusei Yokohama, Suzu Hirose, Hokuto Matsumura',
    'thoi_luong' => 118,
    'do_tuoi' => 'T16',
    'ngay_khoi_chieu' => '2026-11-27',
    'poster' => 'img/903900734_1903302223990488_2746448988691477355_n.jpg',
    'mo_ta' => '"15 năm yêu nhau, một đời lạc giữa những ngã rẽ của số phận." Kai và Akihisa gắn bó từ thời thanh xuân tại hòn đảo nhỏ vùng Setouchi, nhưng khoảng cách, định kiến và những biến cố trưởng thành dần đẩy họ về hai hướng khác nhau.

Chuyển thể từ tiểu thuyết đoạt giải của Yuu Nagira dưới bàn tay đạo diễn Michihito Fujii, phim chạm đến trái tim người xem bằng câu chuyện tình yêu chân thực đến xót xa.',
    'trang_thai' => 'dang_chieu',
  ),
  18 => 
  array (
    'id' => 19,
    'the_loai_id' => 5,
    'ten' => 'Kumanthong: Quỷ Thắp Nhang',
    'dao_dien' => 'Đang cập nhật',
    'dien_vien' => 'Đang cập nhật',
    'thoi_luong' => 104,
    'do_tuoi' => 'T18',
    'ngay_khoi_chieu' => '2026-11-27',
    'poster' => 'img/930413310_1670570037777393_147385266496976479_n.jpg',
    'mo_ta' => '"Thắp nhang hoặc toi mạng" — vì tuyệt vọng trong cuộc sống và công việc, một người phụ nữ tìm đến nghi lễ nuôi búp bê Kumanthong để cầu tài lộc. Ban đầu mọi ước nguyện đều thành hiện thực, nhưng khi quy tắc thắp nhang bị phá vỡ, ác quỷ bắt đầu đòi lại cái giá bằng máu.

Phim khai thác sâu yếu tố bùa ngải Đông Nam Á, không khí ngột ngạt và nhiều phân đoạn kinh dị nặng đô.',
    'trang_thai' => 'dang_chieu',
  ),
  19 => 
  array (
    'id' => 20,
    'the_loai_id' => 6,
    'ten' => 'You Can See Everything - Điểm Mù',
    'dao_dien' => 'Nathan Fielder, Lance Oppenheim',
    'dien_vien' => 'Đang cập nhật',
    'thoi_luong' => 96,
    'do_tuoi' => 'T16',
    'ngay_khoi_chieu' => '2026-11-27',
    'poster' => 'img/920146622_1151697010594086_6845628907906431225_n.jpg',
    'mo_ta' => 'Bộ phim tài liệu – thử nghiệm độc đáo đến từ A24 theo chân những nhân vật tin rằng họ kiểm soát và nhìn thấu mọi góc cạnh trong cuộc sống hiện đại, nhưng lại hoàn toàn mù quáng trước những sự thật hiển nhiên ngay trước mắt.

Cách kể chuyện sắc sảo, hài hước đen và đầy suy ngẫm dành cho khán giả yêu thích điện ảnh tài liệu nghệ thuật.',
    'trang_thai' => 'dang_chieu',
  ),
  20 => 
  array (
    'id' => 21,
    'the_loai_id' => 1,
    'ten' => 'Những Thảm Họa Phiêu Lưu Mới Của Cliff Booth',
    'dao_dien' => 'David Fincher',
    'dien_vien' => 'Brad Pitt',
    'thoi_luong' => 132,
    'do_tuoi' => 'T18',
    'ngay_khoi_chieu' => '2026-11-25',
    'poster' => 'img/the-further-mis-adventures-of-cliff-booth-3_1795494454707.webp',
    'mo_ta' => 'Trở lại Hollywood thập niên 1970, gã diễn viên đóng thế lọc lõi Cliff Booth (Brad Pitt) nay kiêm luôn vai trò "người dọn dẹp" hậu trường cho các hãng phim lớn. Một hợp đồng tưởng chừng đơn giản lại kéo anh vào âm mưu thanh trừng đẫm máu của giới mafia điện ảnh.

Sự kết hợp giữa đạo diễn David Fincher và Brad Pitt mang đến bầu không khí gai góc, châm biếm và hành động dứt khoát.',
    'trang_thai' => 'dang_chieu',
  ),
  21 => 
  array (
    'id' => 22,
    'the_loai_id' => 3,
    'ten' => 'Đấu Trường Sinh Tử: Bình Minh Ngày Chiêu Quân',
    'dao_dien' => 'Francis Lawrence',
    'dien_vien' => 'Joseph Zada, Whitney Peak, Mckenna Grace',
    'thoi_luong' => 142,
    'do_tuoi' => 'T16',
    'ngay_khoi_chieu' => '2026-11-20',
    'poster' => 'img/904135329_1806606847721257_5880288954358696835_n.jpg',
    'mo_ta' => 'Lấy bối cảnh 24 năm trước hành trình của Katniss Everdeen, phần tiền truyện mở ra vào sáng ngày Lễ Chiêu Quân của kỳ Đấu Trường Sinh Tử lần thứ 50 — nơi số lượng vật tế bị nhân đôi. Chàng trai trẻ Haymitch Abernathy từ Quận 12 bị kéo vào đấu trường tàn khốc nhất lịch sử Panem.

Quy mô hoành tráng, chuẩn định dạng IMAX với những màn sinh tồn nghẹt thở và chiều sâu tâm lý.',
    'trang_thai' => 'dang_chieu',
  ),
  22 => 
  array (
    'id' => 23,
    'the_loai_id' => 2,
    'ten' => 'Trại Giam Hạnh Phúc',
    'dao_dien' => 'Trung Lùn',
    'dien_vien' => 'Tuấn Trần, Tiến Luật, Ma Ran Đô, La Thành, Hoàng Phi',
    'thoi_luong' => 115,
    'do_tuoi' => 'T16',
    'ngay_khoi_chieu' => '2026-11-20',
    'poster' => 'img/861905411_1665625608259277_7977635870350551316_n.jpg',
    'mo_ta' => '"Mỗi người một án, cả đám một nhà" — tại một trại giam vùng quê yên bình, nhóm phạm nhân với đủ mọi hoàn cảnh oái oăm bất ngờ trở thành chỗ dựa tinh thần cho nhau dưới sự quản giáo nghiêm khắc nhưng ấm áp.

Quy tụ dàn diễn viên hài – thực lực Tuấn Trần, Tiến Luật, Ma Ran Đô, phim mang đến vừa tiếng cười sảng khoái vừa những khoảng lặng xúc động về tình người và cơ hội làm lại cuộc đời.',
    'trang_thai' => 'dang_chieu',
  ),
  23 => 
  array (
    'id' => 24,
    'the_loai_id' => 4,
    'ten' => 'Ma Mút Con Vượt Kỷ Băng Hà',
    'dao_dien' => 'Đang cập nhật',
    'dien_vien' => 'Đang cập nhật',
    'thoi_luong' => 90,
    'do_tuoi' => 'P',
    'ngay_khoi_chieu' => '2026-11-20',
    'poster' => 'img/885360928_1151409064116202_9124060780336681978_n.jpg',
    'mo_ta' => 'Bị lạc khỏi đàn trong một trận bão tuyết lớn, chú voi ma mút con nhỏ bé phải tự mình vượt qua những cánh đồng băng giá và kết bạn cùng các loài thú hoang dã vui nhộn để tìm đường về với mẹ.

Hoạt hình rực rỡ sắc màu, ngập tràn âm nhạc sôi động và thông điệp yêu thương dành cho khán giả nhí cùng cả gia đình.',
    'trang_thai' => 'dang_chieu',
  ),
  24 => 
  array (
    'id' => 25,
    'the_loai_id' => 4,
    'ten' => 'Kiến Lé Phiêu Lưu Ký',
    'dao_dien' => 'Đang cập nhật',
    'dien_vien' => 'Đang cập nhật',
    'thoi_luong' => 88,
    'do_tuoi' => 'P',
    'ngay_khoi_chieu' => '2026-11-20',
    'poster' => 'img/893347149_1441018127514000_1669733682980596904_n.jpg',
    'mo_ta' => 'Từ thương hiệu Ong Nhí Phiêu Lưu Ký: chú kiến nhỏ hậu đậu nhưng tốt bụng bất ngờ bị cuốn vào nhiệm vụ giải cứu đàn kiến khỏi cơn hạn hán và sự truy đuổi của bầy bọ hung.

Tạo hình ngộ nghĩnh, tiết tấu vui tươi và nhiều tình huống hài hước nhẹ nhàng, thích hợp cho trẻ em và gia đình.',
    'trang_thai' => 'dang_chieu',
  ),
  25 => 
  array (
    'id' => 26,
    'the_loai_id' => 3,
    'ten' => 'Dune: Hành Tinh Cát - Phần Hai (Chiếu lại)',
    'dao_dien' => 'Denis Villeneuve',
    'dien_vien' => 'Timothée Chalamet, Zendaya, Rebecca Ferguson, Javier Bardem',
    'thoi_luong' => 166,
    'do_tuoi' => 'T16',
    'ngay_khoi_chieu' => '2026-11-18',
    'poster' => 'img/480678425_2069160146845260_1495257514194683737_n.jpg',
    'mo_ta' => 'Suất chiếu lại đặc biệt siêu phẩm khoa học viễn tưởng của Denis Villeneuve: Paul Atreides hợp lực cùng Chani và người Fremen để trả thù những kẻ đã hủy diệt gia tộc mình, đồng thời đối mặt lựa chọn giữa tình yêu và số phận vũ trụ.

Nếu bạn từng bỏ lỡ trải nghiệm hình ảnh sa mạc Arrakis kỳ vĩ và âm thanh rung chuyển rạp chiếu, đây là cơ hội không thể bỏ qua.',
    'trang_thai' => 'dang_chieu',
  ),
  26 => 
  array (
    'id' => 27,
    'the_loai_id' => 2,
    'ten' => 'Ebenezer Phép Màu Đêm Giáng Sinh',
    'dao_dien' => 'Ti West',
    'dien_vien' => 'Johnny Depp, Andrea Riseborough',
    'thoi_luong' => 114,
    'do_tuoi' => 'T13',
    'ngay_khoi_chieu' => '2026-11-13',
    'poster' => 'img/861854281_1428592139475193_3975946591028770448_n.jpg',
    'mo_ta' => 'Johnny Depp hóa thân thành lão thương gia keo kiệt Ebenezer Scrooge sống cô độc tại London thế kỷ 19. Vào đêm Giáng Sinh lạnh giá, ba hồn ma Quá Khứ, Hiện Tại và Tương Lai lần lượt xuất hiện để soi chiếu cuộc đời ông.

Tác phẩm kết hợp nét u tối ma mị của đạo diễn Ti West với thông điệp nhân văn kinh điển về sự thức tỉnh và lòng trắc ẩn.',
    'trang_thai' => 'dang_chieu',
  ),
  27 => 
  array (
    'id' => 28,
    'the_loai_id' => 3,
    'ten' => 'Godzilla Trừ Không',
    'dao_dien' => 'Takashi Yamazaki',
    'dien_vien' => 'Ryunosuke Kamiki, Minami Hamabe',
    'thoi_luong' => 125,
    'do_tuoi' => 'T16',
    'ngay_khoi_chieu' => '2026-11-06',
    'poster' => 'img/godzilla-minus-zero-3_1789024056336.jpg',
    'mo_ta' => 'Phần tiếp theo của hiện tượng toàn cầu Godzilla Minus One: khi nước Nhật vừa gượng dậy sau thảm họa đầu tiên, một mối đe dọa quái vật khổng lồ mới trỗi dậy từ lòng đại dương, đẩy con người vào cuộc chiến sinh tồn không cân sức.

Kỹ xảo chân thực, quy mô tàn phá choáng ngợp cùng câu chuyện cảm động về nghị lực con người.',
    'trang_thai' => 'dang_chieu',
  ),
  28 => 
  array (
    'id' => 29,
    'the_loai_id' => 1,
    'ten' => 'Ramayana: Khởi Nguồn Một Huyền Thoại',
    'dao_dien' => 'Nitesh Tiwari',
    'dien_vien' => 'Ranbir Kapoor, Sai Pallavi, Yash',
    'thoi_luong' => 150,
    'do_tuoi' => 'T13',
    'ngay_khoi_chieu' => '2026-11-06',
    'poster' => 'img/887228223_2227754671422812_534803098330863933_n.jpg',
    'mo_ta' => 'Bom tấn sử thi hoành tráng bậc nhất điện ảnh Ấn Độ chuyển thể từ thiên anh hùng ca Ramayana. Phim kể về hành trình lưu đày của hoàng tử Rama và cuộc chiến vĩ đại chống lại quỷ vương Ravana để giải cứu công chúa Sita.

Đầu tư kỹ xảo quy mô lớn, phục trang lộng lẫy cùng những trận đại chiến mãn nhãn, có cả bản lồng tiếng và phụ đề.',
    'trang_thai' => 'dang_chieu',
  ),
  29 => 
  array (
    'id' => 30,
    'the_loai_id' => 2,
    'ten' => 'Chị Chị Em Em 3',
    'dao_dien' => 'Nguyễn Hữu Hoàng',
    'dien_vien' => 'Steven Nguyễn, Kỳ Duyên',
    'thoi_luong' => 120,
    'do_tuoi' => 'T18',
    'ngay_khoi_chieu' => '2026-10-30',
    'poster' => 'img/images (1).jpg',
    'mo_ta' => '"Với tôi, em là một đồng minh nguy hiểm." Phần ba của thương hiệu tâm lý – giật gân Việt đưa khán giả vào thế giới hào nhoáng nhưng đầy toan tính của giới thượng lưu, nơi những mối quan hệ hợp tác che giấu âm mưu phản bội và trả thù.

Phim cuốn hút nhờ kịch bản nhiều lớp mặt nạ, nhịp điệu căng thẳng và màn kết hợp mới mẻ giữa Kỳ Duyên và Steven Nguyễn.',
    'trang_thai' => 'dang_chieu',
  ),
);
        foreach ($phims as &$p) {
            $p['created_at'] = $now;
            $p['updated_at'] = $now;
        }
        unset($p);
        DB::table('phim')->insert($phims);

        $phimTheLoai = array_map(fn($p) => ['phim_id' => $p['id'], 'the_loai_id' => $p['the_loai_id']], $phims);
        DB::table('phim_the_loai')->insert($phimTheLoai);

        // 4. Phong chieu, Hang ve & 140 Ghe
        DB::table('phong_chieu')->insert([
            ['id' => 1, 'ten' => 'Phòng Chiếu 01 (Standard 80 ghế)', 'so_hang' => 8, 'so_cot' => 10, 'mo_ta' => 'Màn hình 4K Laser, âm thanh Dolby 7.1'],
            ['id' => 2, 'ten' => 'Phòng Chiếu 02 (Boutique 60 ghế)', 'so_hang' => 6, 'so_cot' => 10, 'mo_ta' => 'Phòng chiếu ấm cúng chuyên phim nghệ thuật'],
        ]);

        DB::table('hang_ve')->insert([
            ['id' => 1, 'ten' => 'Ghế Thường', 'ma_mau' => '#4c1d95', 'gia_phu_thu' => 0, 'mo_ta' => 'Ghế tiêu chuẩn'],
            ['id' => 2, 'ten' => 'Ghế VIP', 'ma_mau' => '#db2777', 'gia_phu_thu' => 20000, 'mo_ta' => 'Khu vực trung tâm tầm nhìn đẹp nhất'],
            ['id' => 3, 'ten' => 'Ghế Đôi (Sweetbox)', 'ma_mau' => '#dc2626', 'gia_phu_thu' => 40000, 'mo_ta' => 'Hàng ghế cuối riêng tư'],
        ]);

        $ghes = [];
        $gid = 1;
        foreach ([1 => ['A','B','C','D','E','F','G','H'], 2 => ['A','B','C','D','E','F']] as $phongId => $hangs) {
            $lastHang = end($hangs);
            foreach ($hangs as $h) {
                $hangVeId = 1;
                if (in_array($h, ['D', 'E', 'F'], true) && $h !== $lastHang) {
                    $hangVeId = 2;
                } elseif ($h === $lastHang) {
                    $hangVeId = 3;
                }
                for ($c = 1; $c <= 10; $c++) {
                    $ghes[] = [
                        'id' => $gid++,
                        'phong_chieu_id' => $phongId,
                        'hang_ve_id' => $hangVeId,
                        'hang_chu' => $h,
                        'so_cot' => $c,
                        'ma_ghe' => $h . $c,
                    ];
                }
            }
        }
        DB::table('ghe')->insert($ghes);

        // 5. Suat chieu tu hom nay tro di
        $d0 = date('Y-m-d');
        $d1 = date('Y-m-d', strtotime('+1 day'));
        $d2 = date('Y-m-d', strtotime('+2 days'));
        $d3 = date('Y-m-d', strtotime('+3 days'));
        $d4 = date('Y-m-d', strtotime('+4 days'));

        DB::table('suat_chieu')->insert([
            ['id' => 1, 'phim_id' => 1, 'phong_chieu_id' => 1, 'bat_dau' => "$d0 18:15:00", 'ket_thuc' => "$d0 20:15:00", 'gia_co_ban' => 55000, 'trang_thai' => 'dang_mo'],
            ['id' => 2, 'phim_id' => 1, 'phong_chieu_id' => 1, 'bat_dau' => "$d0 20:30:00", 'ket_thuc' => "$d0 22:30:00", 'gia_co_ban' => 60000, 'trang_thai' => 'dang_mo'],
            ['id' => 3, 'phim_id' => 2, 'phong_chieu_id' => 2, 'bat_dau' => "$d1 19:00:00", 'ket_thuc' => "$d1 21:00:00", 'gia_co_ban' => 50000, 'trang_thai' => 'dang_mo'],
            ['id' => 4, 'phim_id' => 3, 'phong_chieu_id' => 1, 'bat_dau' => "$d1 19:30:00", 'ket_thuc' => "$d1 21:30:00", 'gia_co_ban' => 65000, 'trang_thai' => 'dang_mo'],
            ['id' => 5, 'phim_id' => 4, 'phong_chieu_id' => 2, 'bat_dau' => "$d2 17:30:00", 'ket_thuc' => "$d2 19:25:00", 'gia_co_ban' => 45000, 'trang_thai' => 'dang_mo'],
            ['id' => 6, 'phim_id' => 5, 'phong_chieu_id' => 1, 'bat_dau' => "$d2 21:00:00", 'ket_thuc' => "$d2 22:50:00", 'gia_co_ban' => 60000, 'trang_thai' => 'dang_mo'],
            ['id' => 7, 'phim_id' => 6, 'phong_chieu_id' => 2, 'bat_dau' => "$d3 19:00:00", 'ket_thuc' => "$d3 20:45:00", 'gia_co_ban' => 55000, 'trang_thai' => 'dang_mo'],
            ['id' => 8, 'phim_id' => 8, 'phong_chieu_id' => 1, 'bat_dau' => "$d4 15:00:00", 'ket_thuc' => "$d4 17:15:00", 'gia_co_ban' => 45000, 'trang_thai' => 'dang_mo'],
        ]);

        // 6. Don ve & Ve QR mau
        DB::table('don_ve')->insert([
            ['id' => 1, 'user_id' => 3, 'suat_chieu_id' => 1, 'ma_don' => 'CM-20261213-001', 'tong_tien' => 150000, 'phuong_thuc' => 'vietqr', 'trang_thai' => 'da_thanh_toan', 'ngay_dat' => $now],
            ['id' => 2, 'user_id' => 3, 'suat_chieu_id' => 3, 'ma_don' => 'CM-20261213-002', 'tong_tien' => 140000, 'phuong_thuc' => 'tai_quay', 'trang_thai' => 'da_thanh_toan', 'ngay_dat' => $now],
        ]);

        DB::table('ve')->insert([
            ['id' => 1, 'don_ve_id' => 1, 'suat_chieu_id' => 1, 'ghe_id' => 45, 'user_id' => 3, 'ma_ve' => 'a1b2c3d4e5f60718293a4b5c6d7e8f90', 'gia_ve' => 75000, 'da_soat_luc' => null, 'nguoi_soat_id' => null],
            ['id' => 2, 'don_ve_id' => 1, 'suat_chieu_id' => 1, 'ghe_id' => 46, 'user_id' => 3, 'ma_ve' => 'b2c3d4e5f60718293a4b5c6d7e8f90a1', 'gia_ve' => 75000, 'da_soat_luc' => $now, 'nguoi_soat_id' => 2],
            ['id' => 3, 'don_ve_id' => 2, 'suat_chieu_id' => 3, 'ghe_id' => 115, 'user_id' => 3, 'ma_ve' => 'e5f60718293a4b5c6d7e8f90a1b2c3d4', 'gia_ve' => 70000, 'da_soat_luc' => null, 'nguoi_soat_id' => null],
            ['id' => 4, 'don_ve_id' => 2, 'suat_chieu_id' => 3, 'ghe_id' => 116, 'user_id' => 3, 'ma_ve' => 'f60718293a4b5c6d7e8f90a1b2c3d4e5', 'gia_ve' => 70000, 'da_soat_luc' => null, 'nguoi_soat_id' => null],
        ]);

        DB::table('luot_soat_ve')->insert([
            ['id' => 1, 've_id' => 2, 'suat_chieu_id' => 1, 'ma_ve_nhap' => 'b2c3d4e5f60718293a4b5c6d7e8f90a1', 'nhan_vien_id' => 2, 'ket_qua' => 'hop_le', 'ghi_chu' => 'Ghế E6 - Nguyễn Thị Lan', 'thoi_gian' => $now],
        ]);
    }
}