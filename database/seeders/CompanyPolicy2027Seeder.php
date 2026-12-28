<?php

namespace Database\Seeders;

use App\Models\CompanyPolicy;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class CompanyPolicy2027Seeder extends Seeder
{
    public function run(): void
    {
        // Sync core work schedule settings with the 2027 policy
        Setting::setVal('default_work_start', '09:00');
        Setting::setVal('default_work_end', '17:00');
        Setting::setVal('weekly_holidays', json_encode([5])); // Friday

        $policies = [
            [
                'sort_order' => 0,
                'icon' => 'ri-shield-star-line',
                'title' => 'Work System & Organization — Effective January 2027',
                'title_ar' => 'نظام الشغل والتنظيم بينا – يبدأ من يناير 2027',
                'content' => "We work together to deliver strong, consistent work worthy of all of us. To keep everything running smoothly and clearly without confusion, we organized our daily work rules based on our internal system.\n\nOur core principle is simple and clear: any raise or bonus is appreciation for your effort, and any deduction protects the general order. Just as there are bonuses and rewards for commitment, there are deductions when the system is impacted — so fairness and clarity prevail for everyone.",
                'content_ar' => "يا شباب، إحنا شغالين مع بعض عشان نعمل شغل قوي ومستمر يليق بينا كلنا، وعشان الدنيا تمشي بسلاسة ووضوح من غير أي لبس أو اجتهادات، ظبطنا قواعد الشغل اليومية بناءً على نظامنا الداخلي والضوابط المنظمة للعمل.\n\nالقاعدة الأساسية عندنا بسيطة وواضحة: أي زيادة أو بونص هي تقدير لمجهودك، وأي خصم هو حفاظ على النظام العام، وزي ما في بونص ومكافأة على الالتزام، في خصم لما النظام بيتأثر؛ عشان العدل والوضوح يبقوا بيننا كلنا.",
            ],
            [
                'sort_order' => 1,
                'icon' => 'ri-time-line',
                'title' => '1. Working Days & Hours',
                'title_ar' => '1- مواعيد وأيام الشغل',
                'content' => "• Core working days are Saturday through Thursday.\n• Working hours are from 9:00 AM to 5:00 PM.\n• Friday is the weekly holiday for everyone.\n• Commitment to arriving and leaving on time is the foundation of our daily work.",
                'content_ar' => "• أيام الشغل الأساسية بتكون من السبت للخميس.\n• مواعيد الشغل من الساعة 9 صباحًا لحد 5 مساءً.\n• يوم الجمعة إجازة أسبوعية للجميع.\n• الالتزام بالحضور والانصراف في المواعيد المحددة أساس شغلنا اليومي.",
            ],
            [
                'sort_order' => 2,
                'icon' => 'ri-alarm-line',
                'title' => '2. Attendance & Lateness',
                'title_ar' => '2- الحضور والتأخير',
                'content' => "• Daily attendance and departure tracking officially begins on January 1, 2027.\n• In case of lateness, we first give friendly reminders and warnings to help adjust the rhythm.\n• If lateness continues without justification, scheduled disciplinary actions and deductions apply to preserve order and fairness across the team.",
                'content_ar' => "• تسجيل الحضور والانصراف اليومي هيبدأ رسميًا اعتبارًا من 1 يناير 2027.\n• لو حصل تأخير عن الميعاد، في البداية بننبه ونحذر أكتر من مرة عشان نظبط الإيقاع.\n• لو التأخير استمر بدون مبرر، بنمشي في الإجراءات المقررة والخصومات؛ حفاظًا على النظام العام وضمان إن الشغل يمشي على نفس المستوى للجميع.",
            ],
            [
                'sort_order' => 3,
                'icon' => 'ri-calendar-close-line',
                'title' => '3. Absence & Vacations',
                'title_ar' => '3- الغياب والإجازات',
                'content' => "• Unexcused absence results in deducting 1 full day's pay (based on 26 working days) to maintain general order.\n• Vacation days are calculated as a 0.5-day deduction unless waived by management.\n• Exceptional circumstances are evaluated case by case and deductions may be waived at management's discretion.\n• Please notify us in advance whenever you need leave or emergency absence so we can plan ahead.",
                'content_ar' => "• في حالة الغياب بدون إذن أو عذر مقبول، بيتم خصم أجر يوم الغياب (من أصل 26 يوم عمل)؛ حفاظًا على النظام العام.\n• الإجازة تُحسب بخصم نصف يوم ما لم تقرر الإدارة عدم الخصم.\n• في بعض حالات الغياب الاستثنائية بنقدّرها وبنراعي ظروف كل حالة على حدة، وممكن نتجاوز عن خصم اليوم حسب تقدير الموقف.\n• لازم إبلاغنا مسبقًا في حالة الحاجة إلى إجازة أو غياب اضطراري كلما أمكن ذلك عشان نرتب أمورنا من بدري.",
            ],
            [
                'sort_order' => 4,
                'icon' => 'ri-flashlight-line',
                'title' => '4. Overtime & Official Holiday Work',
                'title_ar' => '4- العمل الإضافي والإجازات',
                'content' => "In appreciation of any extra effort outside standard hours:\n• Working on an official holiday is compensated at 2x the daily wage.\n• Every 1 hour of approved overtime counts as 2 hours of compensatory credit, subject to prior approval and overtime guidelines.",
                'content_ar' => "تقديرًا لأي مجهود إضافي خارج الوقت الأساسي:\n• اللي بيشتغل في يوم إجازته الرسمية بياخد مقابل يعادل ضعف أجر اليوم.\n• كل ساعة عمل إضافية بتتحسب بـ ساعتين كرصيد تعويضي، وده بيكون وفق الموافقة المسبقة والقواعد المنظمة للعمل الإضافي.",
            ],
            [
                'sort_order' => 5,
                'icon' => 'ri-award-line',
                'title' => '5. Commitment Bonus (5%)',
                'title_ar' => '5- مكافأة الالتزام',
                'content' => "• Employees who maintain full attendance and punctuality throughout the month with no unexcused absence or lateness receive an additional 5% monthly bonus in appreciation of their commitment.\n• The bonus is disbursed with the monthly salary based on the commitment evaluation.",
                'content_ar' => "• اللي بيلتزم بالحضور والانصراف طول الشهر بدون غياب أو تأخير غير مبرر، ليه مكافأة شهرية إضافية بنسبة 5% من راتبه الشهري؛ تقديرًا لالتزامه.\n• المكافأة بتتصرف مع راتب الشهر حسب تقييم الالتزام.",
            ],
            [
                'sort_order' => 6,
                'icon' => 'ri-focus-3-line',
                'title' => '6. Focus During Working Hours',
                'title_ar' => '6- التركيز أثناء ساعات العمل',
                'content' => "• Working hours are dedicated to completing our tasks and delivering work at the highest quality.\n• Personal studying, personal reading, or side activities unrelated to core work or job-required development are not permitted during working hours.\n• Everyone is expected to focus on their responsibilities and deliver tasks on time.",
                'content_ar' => "• وقت الشغل مخصص لإنجاز مهامنا وتسليم شغلنا بأعلى جودة.\n• ممنوع الانشغال بالمذاكرة أو القراءة الشخصية أو أي أنشطة جانبية خارج مهام العمل الأساسية أو التطوير المطلوب للشغل خلال ساعات العمل.\n• لازم كل واحد يركز في مسؤولياته وينجز المهام المطلوبة منه في وقتها.",
            ],
            [
                'sort_order' => 7,
                'icon' => 'ri-calendar-check-line',
                'title' => '7. Transition Period & Unified Working Days',
                'title_ar' => '7- الفترة الانتقالية وتوحيد أيام الشغل',
                'content' => "• January 2027 will serve as a transition period for team members with previous different schedule agreements to align smoothly and clearly.\n• Starting February 1, 2027, Saturday work will apply to all members who previously had Saturday off, following agreement on the updated schedule, to unify working days and ensure fairness across the team.",
                'content_ar' => "• شهر يناير 2027 هيكون فترة انتقالية للناس اللي عندها اتفاقات سابقة مختلفة، عشان نظبط الأمور بهدوء ووضوح.\n• بداية من 1 فبراير 2027، هيبدأ تطبيق نظام الشغل يوم السبت على كل اللي كانت ليهم ترتيبات سابقة بإجازة يوم السبت، بعد الاتفاق على تعديل النظام، بهدف توحيد أيام الشغل وتحقيق العدالة بين الجميع.",
            ],
            [
                'sort_order' => 8,
                'icon' => 'ri-file-transfer-line',
                'title' => '8. Termination of Employment',
                'title_ar' => '8- إنهاء علاقة العمل',
                'content' => "• If either party wishes to end the employment relationship, at least one full month's prior notice is required, with full commitment to all handover procedures and rights.",
                'content_ar' => "• في حالة رغبتك أو رغبتنا في إنهاء علاقة العمل، بيتم الإخطار قبلها بشهر كامل على الأقل، مع الالتزام الكامل بالإجراءات والحقوق المنظمة لإنهاء علاقة العمل.",
            ],
            [
                'sort_order' => 9,
                'icon' => 'ri-rocket-2-line',
                'title' => '9. Effective Dates',
                'title_ar' => '9- بداية التطبيق',
                'content' => "• Daily attendance, absence, lateness tracking, deductions, and bonuses take effect starting January 1, 2027.\n• Saturday working schedule for the specified categories takes effect starting February 1, 2027.\n\nWe are building an organized, clear, and fair workplace together; your commitment and effort are always appreciated, and the system exists to protect order and make work smoother for everyone.",
                'content_ar' => "• يبدأ تسجيل الحضور والغياب والتأخير والعمل بنظام الخصومات والمكافآت اعتبارًا من 1 يناير 2027.\n• يبدأ تطبيق نظام العمل يوم السبت للفئات الموضحة اعتبارًا من 1 فبراير 2027.\n\nإحنا مع بعض عشان نبني مكان منظم، واضح، وعادل لكل واحد فينا؛ التزامك ومجهودك ليهم تقديرهم، والنظام موجود عشان يحافظ على النظام العام ويريحنا كلنا في الشغل.",
            ],
        ];

        CompanyPolicy::truncate();
        foreach ($policies as $policy) {
            CompanyPolicy::create($policy);
        }
    }
}
