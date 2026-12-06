<?php

declare(strict_types=1);

namespace console\components\family;

/**
 * Sample categories, title topics and sentence pools of the afamily demo site.
 * Everything here is made-up filler text, not real news.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class CategoryCatalog
{
    # 12062026 Each topic is combined with each angle: 10 topics x 3 angles = 30 unique titles per category.
    public const ANGLES = ['%s: những điều cần biết', 'Góc nhìn chuyên gia về %s', 'Chuyện xoay quanh %s'];

    private const GENERIC = [
        'Đây là nội dung mẫu được tạo để minh họa giao diện trang tin.',
        'Mỗi gia đình có cách riêng, quan trọng là chọn điều phù hợp với hoàn cảnh của mình.',
        'Bắt đầu từ những thay đổi nhỏ sẽ giúp bạn duy trì thói quen lâu dài hơn.',
        'Hãy dành thời gian trao đổi với người thân để cùng nhau thống nhất cách làm.',
        'Theo dõi kết quả trong vài tuần rồi điều chỉnh khi cần thiết.',
        'Việc kiên trì mỗi ngày quan trọng hơn làm thật nhiều trong một lần.',
    ];

    private const DATA = [
        'giao-duc' => [
            'name' => 'Giáo dục', 'description' => 'Học tập, trường lớp và đồng hành cùng con.',
            'topics' => ['Chọn trường mầm non cho bé', 'Phương pháp học tiếng Anh tại nhà', 'Giúp con yêu thích môn Toán', 'Định hướng nghề nghiệp cho học sinh lớp 9', 'Cân bằng giữa học và chơi', 'Kỹ năng tự học của học sinh tiểu học', 'Học trực tuyến hiệu quả', 'Chuẩn bị cho kỳ thi vào lớp 10', 'Phát triển khả năng đọc hiểu cho trẻ', 'Kỹ năng sống cho trẻ tuổi dậy thì'],
            'sentences' => ['Phụ huynh nên lắng nghe nhu cầu và sở thích của con trước khi chọn phương pháp học.', 'Một góc học tập gọn gàng, đủ sáng giúp trẻ tập trung hơn.', 'Lịch học cố định mỗi ngày tạo cho trẻ thói quen tự giác.', 'Khen ngợi nỗ lực thay vì chỉ nhìn vào điểm số sẽ giúp con tự tin.', 'Thầy cô và gia đình cần phối hợp để theo sát tiến bộ của học sinh.'],
        ],
        'lam-dep' => [
            'name' => 'Làm đẹp', 'description' => 'Chăm sóc da, tóc và phong cách mỗi ngày.',
            'topics' => ['Chăm sóc da mùa hanh khô', 'Chọn kem chống nắng phù hợp', 'Kiểu tóc hợp khuôn mặt tròn', 'Skincare tối giản cho dân văn phòng', 'Trang điểm tự nhiên đi làm', 'Dưỡng tóc sau khi nhuộm', 'Chọn màu son theo tông da', 'Tẩy da chết đúng cách', 'Mặt nạ tự nhiên từ nhà bếp', 'Thói quen ngủ giúp da đẹp'],
            'sentences' => ['Làn da khỏe bắt đầu từ việc làm sạch nhẹ nhàng và dưỡng ẩm đủ.', 'Nên thử sản phẩm mới trên một vùng da nhỏ trước khi dùng cho cả mặt.', 'Chống nắng mỗi ngày là bước quan trọng dù trời nắng hay râm.', 'Uống đủ nước và ngủ đủ giấc cũng góp phần vào vẻ ngoài tươi tắn.', 'Hãy chọn phong cách khiến bạn thoải mái, đó mới là điều đẹp nhất.'],
        ],
        'am-thuc' => [
            'name' => 'Ẩm thực', 'description' => 'Công thức nấu ăn và bữa cơm gia đình.',
            'topics' => ['Canh chua cá lóc đúng vị', 'Bún chả Hà Nội tại nhà', 'Bánh xèo giòn rụm', 'Thực đơn cơm tuần cho cả nhà', 'Món chay thanh đạm ngày rằm', 'Cách kho thịt mềm không bị khô', 'Làm sữa chua nếp cẩm', 'Gỏi cuốn tôm thịt', 'Nấu phở bò nước trong', 'Bánh flan caramel mềm mịn'],
            'sentences' => ['Nguyên liệu tươi là bí quyết đầu tiên của một món ăn ngon.', 'Nêm nếm từ từ, nhiều lần sẽ giúp bạn kiểm soát vị tốt hơn.', 'Giữ lửa nhỏ và kiên nhẫn là cách làm cho thịt kho mềm và thấm.', 'Chuẩn bị sẵn nguyên liệu trước khi nấu giúp bếp gọn và bớt vội vàng.', 'Bữa cơm có đủ rau, đạm và tinh bột sẽ cân bằng dinh dưỡng cho cả nhà.'],
        ],
        'suc-khoe' => [
            'name' => 'Sức khỏe', 'description' => 'Thói quen sống khỏe và phòng bệnh.',
            'topics' => ['Uống đủ nước mỗi ngày', 'Bài tập giãn cơ cho dân văn phòng', 'Giấc ngủ và sức khỏe tim mạch', 'Chế độ ăn giàu rau xanh', 'Phòng cảm cúm khi giao mùa', 'Đi bộ 30 phút mỗi ngày', 'Chăm sóc mắt khi dùng máy tính', 'Giảm căng thẳng bằng thiền', 'Khám sức khỏe định kỳ', 'Bổ sung vitamin D hợp lý'],
            'sentences' => ['Vận động đều đặn giúp cơ thể dẻo dai và tinh thần thoải mái hơn.', 'Khi có triệu chứng bất thường, bạn nên hỏi ý kiến bác sĩ thay vì tự điều trị.', 'Ăn chậm, nhai kỹ giúp hệ tiêu hóa làm việc nhẹ nhàng hơn.', 'Nghỉ giải lao ngắn sau mỗi giờ làm việc giúp giảm mỏi cổ và mắt.', 'Thông tin trong bài chỉ mang tính tham khảo, không thay thế tư vấn y tế.'],
        ],
        'gia-dinh' => [
            'name' => 'Gia đình', 'description' => 'Chuyện nuôi dạy con và gắn kết các thành viên.',
            'topics' => ['Dạy con quản lý tiền tiêu vặt', 'Cùng con đọc sách mỗi tối', 'Bữa cơm gia đình gắn kết', 'Cách trò chuyện với con tuổi teen', 'Chia sẻ việc nhà giữa vợ chồng', 'Giúp con làm quen với trường mới', 'Hạn chế thời gian xem màn hình', 'Tổ chức sinh nhật ấm cúng', 'Chăm sóc ông bà tuổi cao', 'Nuôi thú cưng cùng con'],
            'sentences' => ['Dành mười phút trò chuyện không điện thoại mỗi tối có thể thay đổi cả bầu không khí gia đình.', 'Trẻ học từ hành động của cha mẹ nhiều hơn từ lời nói.', 'Phân chia việc nhà rõ ràng giúp mọi người cảm thấy được chia sẻ.', 'Đặt ra quy tắc chung và cùng tuân thủ sẽ dễ hơn áp đặt một phía.', 'Những truyền thống nhỏ như bữa tối cuối tuần tạo nên kỷ niệm đáng nhớ.'],
        ],
        'giai-tri' => [
            'name' => 'Giải trí', 'description' => 'Phim, nhạc và sự kiện văn hóa.',
            'topics' => ['Phim Việt chiếu rạp mùa lễ', 'Album mới của ca sĩ trẻ', 'Chương trình truyền hình cuối tuần', 'Nghệ sĩ và hoạt động thiện nguyện', 'Liên hoan phim quốc tế', 'Vở nhạc kịch hội tụ dàn diễn viên', 'Cuốn tiểu thuyết được yêu thích', 'Triển lãm nghệ thuật đương đại', 'Game show dành cho gia đình', 'Đêm nhạc acoustic ấm áp'],
            'sentences' => ['Một bộ phim hay là cái cớ tốt để cả nhà ngồi lại bên nhau.', 'Khán giả ngày càng quan tâm đến chất lượng nội dung hơn là quảng bá ồn ào.', 'Các buổi biểu diễn nhỏ thường mang lại cảm xúc gần gũi hơn.', 'Đọc thêm đánh giá từ nhiều nguồn trước khi chọn xem sẽ giúp bạn đỡ thất vọng.', 'Hãy ủng hộ các tác phẩm trong nước bằng cách xem qua kênh chính thống.'],
        ],
        'du-lich' => [
            'name' => 'Du lịch', 'description' => 'Điểm đến, lịch trình và kinh nghiệm di chuyển.',
            'topics' => ['Đà Lạt mùa hoa dã quỳ', 'Hà Giang mùa tam giác mạch', 'Kinh nghiệm đi Phú Quốc tiết kiệm', 'Homestay Sa Pa nhìn ra núi', 'Ẩm thực đường phố Huế', 'Biển Quy Nhơn yên bình', 'Lịch trình Hội An ba ngày', 'Chuẩn bị hành lý cho chuyến đi xa', 'Du lịch cùng trẻ nhỏ', 'Cắm trại cuối tuần gần Hà Nội'],
            'sentences' => ['Đặt phòng và vé sớm thường giúp bạn tiết kiệm được đáng kể.', 'Nên kiểm tra dự báo thời tiết trước khi chốt lịch trình.', 'Mang theo ít đồ nhưng đủ dùng sẽ giúp chuyến đi nhẹ nhàng hơn.', 'Dành một buổi trống trong lịch trình để dạo chơi tự do luôn là lựa chọn hay.', 'Tôn trọng văn hóa địa phương và giữ gìn môi trường là điều ai cũng nên làm.'],
        ],
    ];

    /**
     * @return array<string,array{name:string,description:string,topics:string[],sentences:string[]}>
     */
    public static function all(): array
    {
        return self::DATA;
    }

    /**
     * @return string[] unique titles of one category
     */
    public static function titles(string $slug): array
    {
        $titles = [];
        foreach (self::DATA[$slug]['topics'] as $topic) {
            foreach (self::ANGLES as $angle) {
                $lower = mb_strtolower(mb_substr($topic, 0, 1)) . mb_substr($topic, 1);
                $titles[] = sprintf($angle, str_starts_with($angle, '%s') ? $topic : $lower);
            }
        }
        return $titles;
    }

    /**
     * @return string[]
     */
    public static function sentences(string $slug): array
    {
        return array_merge(self::DATA[$slug]['sentences'], self::GENERIC);
    }
}
