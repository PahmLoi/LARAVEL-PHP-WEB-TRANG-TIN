<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   /**
 * Run the database seeds.
 */
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Thêm 'use Illuminate\Support\Facades\DB;' và 'use Illuminate\Support\Carbon;' ở đầu file
        
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('comments')->truncate();
        DB::table('seo_metadata')->truncate();
        DB::table('article_tags')->truncate();
        DB::table('article_categories')->truncate();
        DB::table('articles')->truncate();

        // === ĐỊNH NGHĨA ẢNH ===
        $img_ai_1 = '/images/Ai.jpg';
        $img_worldcup = '/images/worldcup.jpg';
        $img_apec = '/images/Taichinh.jpg'; // Dùng tạm ảnh Tài chính
        $img_pc = '/images/PC.jpg';
        $img_giaothong = '/images/giaothong.jpg';
        $img_maraton = '/images/maraton.jpg';
        $img_taichinh = '/images/Taichinh.jpg';
        $img_5ngonngu = '/images/5ngonngu.jpg';

        // === CHÈN 8 BÀI VIẾT (VỚI NỘI DUNG HTML ĐẦY ĐỦ) ===
        DB::table('articles')->insert([
            [
                'article_id' => 1,
                'title' => 'AI tạo sinh (Generative AI) sẽ thay đổi ngành lập trình mãi mãi',
                'slug' => 'generative-ai-thay-doi-lap-trinh',
                'excerpt' => 'Không còn là khoa học viễn tưởng, AI tạo sinh đang viết code, vá lỗi và thay đổi cách chúng ta xây dựng phần mềm.',
                'content' => '<p>Không còn là khoa học viễn tưởng, AI tạo sinh (Generative AI) đang viết code, vá lỗi và thay đổi hoàn toàn cách chúng ta xây dựng phần mềm. Các mô hình như GitHub Copilot không chỉ gợi ý code, mà còn có thể viết toàn bộ hàm chức năng dựa trên mô tả bằng ngôn ngữ tự nhiên.</p><p>Điều này đặt ra câu hỏi lớn cho tương lai của ngành lập trình: Vai trò của lập trình viên sẽ thay đổi như thế nào? Thay vì viết từng dòng code, có thể chúng ta sẽ trở thành người "ra lệnh", người giám sát và người kiểm thử chất lượng cho AI.</p><h3>Tác động đến Doanh nghiệp</h3><blockquote>Các doanh nghiệp ứng dụng Generative AI sớm đang ghi nhận hiệu suất làm việc của lập trình viên tăng từ 30-50%. Đây là một con số không thể bỏ qua.</blockquote><p>Tuy nhiên, các vấn đề về bản quyền code do AI tạo ra và bảo mật thông tin khi "dạy" AI trên code nội bộ vẫn là những thách thức lớn cần được giải quyết.</p>',
                'author_id' => 3, 'status' => 'published', 'visibility' => 'public',
                'featured_image_url' => $img_ai_1,
                'published_at' => Carbon::now()->subHours(1), 'view_count' => 150, 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()
            ],
            [
                'article_id' => 2,
                'title' => 'Vòng chung kết World Cup 2026 có thể thay đổi thể thức',
                'slug' => 'world-cup-2026-thay-doi-the-thuc',
                'excerpt' => 'FIFA đang xem xét lại thể thức 3 đội một bảng cho World Cup 2026 sau thành công của vòng bảng 4 đội tại Qatar.',
                'content' => '<p>FIFA đang xem xét lại thể thức 3 đội một bảng cho World Cup 2026 sau thành công vang dội của vòng bảng 4 đội tại Qatar 2022. Thể thức 4 đội đã tạo ra những trận cầu kịch tính đến phút chót.</p><p>Với việc World Cup 2026 tăng số lượng đội tham gia lên 48, thể thức ban đầu (16 bảng, mỗi bảng 3 đội) được đề xuất để giữ nguyên tổng số trận đấu. Tuy nhiên, rủi ro về "bắt tay" ở lượt trận cuối cùng là rất cao.</p><h3>Các kịch bản mới</h3><p>Một kịch bản mới đang được thảo luận là chia thành 12 bảng, mỗi bảng 4 đội. Hai đội đứng đầu mỗi bảng và 8 đội thứ ba có thành tích tốt nhất sẽ vào vòng 1/16 (vòng 32 đội). Thể thức này sẽ làm tăng tổng số trận đấu của giải lên 104 trận, thay vì 80 trận như dự kiến.</p>',
                'author_id' => 2, 'status' => 'published', 'visibility' => 'public',
                'featured_image_url' => $img_worldcup,
                'published_at' => Carbon::now()->subHours(2), 'view_count' => 210, 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()
            ],
            [
                'article_id' => 3, 'title' => 'Hội nghị thượng đỉnh APEC kết thúc với nhiều cam kết',
                'slug' => 'hoi-nghi-apec-ket-thuc',
                'excerpt' => 'Các nhà lãnh đạo cam kết thúc đẩy thương mại tự do, chuyển đổi số và phát triển bền vững.',
                'content' => '<p>Hội nghị các nhà lãnh đạo kinh tế APEC đã kết thúc tốt đẹp với việc thông qua Tuyên bố chung, nhấn mạnh cam kết duy trì đà tăng trưởng kinh tế, thúc đẩy thương mại tự do và mở cửa.</p><h3>Chuyển đổi số là trọng tâm</h3><p>Một trong những nội dung chính được thảo luận là tầm quan trọng của chuyển đổi số. Các nền kinh tế thành viên nhất trí tăng cường hợp tác trong việc phát triển hạ tầng số, an ninh mạng và tạo điều kiện cho thương mại điện tử xuyên biên giới. Phát triển bền vững và kinh tế xanh cũng là những ưu tiên hàng đầu được đề cập.</p>',
                'author_id' => 2, 'status' => 'published', 'visibility' => 'public',
                'featured_image_url' => $img_apec,
                'published_at' => Carbon::now()->subHours(3), 'view_count' => 180, 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()
            ],
            [
                'article_id' => 4, 'title' => 'Sự trở lại của máy tính cá nhân (PC) sau đại dịch',
                'slug' => 'su-tro-lai-cua-pc',
                'excerpt' => 'Doanh số PC bất ngờ tăng trở lại khi mô hình làm việc lai (hybrid work) trở nên phổ biến.',
                'content' => '<p>Sau nhiều năm sụt giảm, thị trường PC toàn cầu bất ngờ ghi nhận mức tăng trưởng dương trong quý 3. Báo cáo từ Gartner cho thấy nhu cầu về máy tính xách tay và máy tính để bàn tăng vọt do các công ty áp dụng mô hình làm việc lai (hybrid work).</p><p>Người lao động cần các thiết bị mạnh mẽ và đáng tin cậy hơn ở nhà, thay vì chỉ dựa vào thiết bị di động. Các nhà sản xuất như Dell, HP và Lenovo đều báo cáo doanh số vượt dự kiến. Tuy nhiên, tình trạng thiếu hụt chip bán dẫn vẫn có thể ảnh hưởng đến nguồn cung trong quý 4.</p>',
                'author_id' => 3, 'status' => 'published', 'visibility' => 'public',
                'featured_image_url' => $img_pc,
                'published_at' => Carbon::now()->subHours(4), 'view_count' => 95, 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()
            ],
            [
                'article_id' => 5, 'title' => 'Giải pháp nào cho tắc nghẽn giao thông đô thị?',
                'slug' => 'giai-phap-tac-nghen-giao-thong',
                'excerpt' => 'Các chuyên gia đề xuất phát triển giao thông công cộng và ứng dụng công nghệ để giải quyết vấn đề.',
                'content' => '<p>Tại hội thảo quốc gia về quy hoạch đô thị, các chuyên gia hàng đầu đã đưa ra nhiều giải pháp nhằm giải quyết bài toán tắc nghẽn giao thông tại các thành phố lớn.</p><blockquote>Giải pháp căn cơ nhất vẫn là phát triển hệ thống giao thông công cộng khối lượng lớn như tàu điện ngầm (Metro) và xe buýt nhanh (BRT).</blockquote><p>Bên cạnh đó, việc ứng dụng công nghệ AI vào điều phối đèn tín hiệu, phân luồng giao thông và cung cấp thông tin thời gian thực cho người dân cũng được xem là giải pháp cấp bách. Chính phủ cam kết sẽ ưu tiên ngân sách cho các dự án hạ tầng trọng điểm này.</p>',
                'author_id' => 2, 'status' => 'published', 'visibility' => 'public',
                'featured_image_url' => $img_giaothong,
                'published_at' => Carbon::now()->subHours(5), 'view_count' => 120, 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()
            ],
            [
                'article_id' => 6, 'title' => 'Giải Marathon "Vì một thành phố xanh" thu hút 5000 người',
                'slug' => 'giai-marathon-thanh-pho-xanh',
                'excerpt' => 'Sự kiện thể thao cộng đồng lớn nhất năm đã diễn ra thành công tốt đẹp vào sáng Chủ nhật.',
                'content' => '<p>Sáng Chủ nhật vừa qua, hơn 5000 vận động viên chuyên nghiệp và nghiệp dư đã tham gia Giải Marathon "Vì một thành phố xanh". Sự kiện không chỉ thúc đẩy phong trào thể thao mà còn lan tỏa thông điệp bảo vệ môi trường.</p><p>Các vận động viên thi đấu ở 4 cự ly: 5km, 10km, 21km (bán marathon) và 42km (full marathon). Toàn bộ kinh phí thu được từ việc bán áo chạy (bib) sẽ được quyên góp cho quỹ trồng cây xanh của thành phố. Đây là năm thứ 3 giải được tổ chức và đã trở thành một sự kiện thường niên được mong đợi.</p>',
                'author_id' => 3, 'status' => 'published', 'visibility' => 'public',
                'featured_image_url' => $img_maraton,
                'published_at' => Carbon::now()->subHours(6), 'view_count' => 80, 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()
            ],
            [
                'article_id' => 7, 'title' => 'Thị trường tài chính toàn cầu biến động mạnh',
                'slug' => 'thi-truong-tai-chinh-bien-dong',
                'excerpt' => 'Chỉ số chứng khoán tại Mỹ và châu Âu đồng loạt giảm điểm sau khi FED công bố dữ liệu lạm phát mới.',
                'content' => '<p>Thị trường tài chính toàn cầu vừa trải qua một phiên giao dịch đầy biến động. Ngay sau khi Cục Dự trữ Liên bang Mỹ (FED) công bố dữ liệu lạm phát cao hơn dự kiến, các chỉ số chính như S&P 500 và Nasdaq đã giảm sâu.</p><p>Làn sóng bán tháo lan sang thị trường châu Âu và châu Á. Các nhà đầu tư lo ngại FED sẽ tiếp tục tăng lãi suất một cách mạnh mẽ để kiềm chế lạm phát, điều này có thể đẩy nền kinh tế vào suy thoái. Giá vàng và đồng USD tăng vọt do tâm lý tìm kiếm nơi trú ẩn an toàn.</p>',
                'author_id' => 2, 'status' => 'published', 'visibility' => 'public',
                'featured_image_url' => $img_taichinh,
                'published_at' => Carbon::now()->subHours(7), 'view_count' => 300, 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()
            ],
            [
                'article_id' => 8, 'title' => '5 ngôn ngữ lập trình đáng học nhất năm 2026',
                'slug' => '5-ngon-ngu-lap-trinh-2026',
                'excerpt' => 'Python vẫn giữ vững ngôi vương, nhưng Rust và Go đang trỗi dậy mạnh mẽ.',
                'content' => '<p>Thế giới công nghệ luôn thay đổi, và các ngôn ngữ lập trình cũng không ngoại lệ. Dựa trên xu hướng tuyển dụng và phát triển dự án, đây là 5 ngôn ngữ bạn nên cân nhắc học trong năm tới:</p><h3>1. Python</h3><p>Vẫn là vua. Python thống trị trong lĩnh vực AI, Khoa học dữ liệu và tự động hóa. Cộng đồng lớn và thư viện phong phú là điểm mạnh không thể chối cãi.</p><h3>2. JavaScript/TypeScript</h3><p>Bắt buộc phải có cho phát triển web (cả front-end và back-end). TypeScript đang dần thay thế JavaScript gốc nhờ tính an toàn về kiểu dữ liệu.</p><h3>3. Rust</h3><p>Ngôi sao đang lên. Rust cung cấp hiệu suất ngang C++ nhưng an toàn hơn về bộ nhớ. Nó đang được ưa chuộng trong lập trình hệ thống, blockchain và WebAssembly.</p><h3>4. Go (Golang)</h3><p>Phát triển bởi Google, Go cực kỳ mạnh mẽ cho các hệ thống back-end hiệu suất cao, microservices và điện toán đám mây.</p><h3>5. SQL</h3><p>Dù không phải là ngôn ngữ lập trình "truyền thống", nhưng hiểu biết sâu về SQL là kỹ năng vàng. Bất cứ ứng dụng nào cũng cần làm việc với cơ sở dữ liệu.</p>',
                'author_id' => 3, 'status' => 'published', 'visibility' => 'public',
                'featured_image_url' => $img_5ngonngu,
                'published_at' => Carbon::now()->subHours(8), 'view_count' => 115, 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()
            ],
        ]);

        // GÁN CHUYÊN MỤC (Giữ nguyên)
        DB::table('article_categories')->insert([
            ['article_id' => 1, 'category_id' => 3], ['article_id' => 2, 'category_id' => 4],
            ['article_id' => 3, 'category_id' => 1], ['article_id' => 4, 'category_id' => 3],
            ['article_id' => 5, 'category_id' => 2], ['article_id' => 6, 'category_id' => 4],
            ['article_id' => 7, 'category_id' => 1], ['article_id' => 8, 'category_id' => 3],
        ]);

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
