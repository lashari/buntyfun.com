<?php

namespace App\Content;

use Carbon\CarbonImmutable;

/**
 * Ramadan 1448 / 2027 for Pakistan. After the moon is sighted change START (and EID) here; nothing else.
 * Times are calculated: Fajr at 18 degrees (University of Islamic Sciences, Karachi), sunset for iftar.
 * Sehri is rounded down and iftar up to the minute. Checked on 12-22-2026 against AlAdhan: at most 1 minute apart.
 */
class Ramadan
{
    /** Expected first fast in Pakistan (8 or 9 February). */
    public const START = '2027-02-09';

    public const EID = '2027-03-10';

    /** Set to true once the Ruet-e-Hilal Committee has announced START. */
    public const CONFIRMED = false;

    /** First date in every 'times' list; minutes after midnight, sehri-iftar, one pair per day, 31 days. */
    public const TIMES_FROM = '2027-02-08';

    public const CITIES = [
        'karachi' => ['name' => 'Karachi', 'ur' => 'کراچی', 'note' => 'Hyderabad, Thatta and nearby towns can differ by several minutes.', 'times' => '353-1102 353-1103 352-1103 351-1104 351-1105 350-1105 350-1106 349-1107 349-1107 348-1108 347-1108 347-1109 346-1110 345-1110 344-1111 344-1111 343-1112 342-1112 341-1113 340-1113 340-1114 339-1114 338-1115 337-1116 336-1116 335-1117 334-1117 333-1118 332-1118 331-1118 330-1119'],
        'lahore' => ['name' => 'Lahore', 'ur' => 'لاہور', 'note' => 'Kasur and Sheikhupura are usually within a few minutes of Lahore.', 'times' => '328-1064 327-1064 326-1065 326-1066 325-1067 324-1068 323-1069 322-1070 322-1070 321-1071 320-1072 319-1073 318-1074 317-1074 316-1075 315-1076 314-1077 313-1078 312-1078 311-1079 310-1080 309-1081 308-1081 307-1082 306-1083 304-1084 303-1084 302-1085 301-1086 300-1087 298-1087'],
        'islamabad' => ['name' => 'Islamabad', 'ur' => 'اسلام آباد', 'note' => 'Islamabad and Rawalpindi are almost identical. Murree can differ slightly.', 'times' => '334-1066 333-1067 333-1067 332-1068 331-1069 330-1070 329-1071 328-1072 328-1073 327-1074 326-1075 325-1076 324-1077 323-1078 322-1078 321-1079 319-1080 318-1081 317-1082 316-1083 315-1084 314-1084 313-1085 311-1086 310-1087 309-1088 308-1089 306-1089 305-1090 304-1091 302-1092'],
        'rawalpindi' => ['name' => 'Rawalpindi', 'ur' => 'راولپنڈی', 'note' => 'Rawalpindi and Islamabad are almost identical, so one calendar works for both.', 'times' => '334-1066 334-1067 333-1068 332-1069 331-1070 330-1071 329-1072 329-1072 328-1073 327-1074 326-1075 325-1076 324-1077 323-1078 322-1079 321-1080 320-1080 318-1081 317-1082 316-1083 315-1084 314-1085 313-1085 312-1086 310-1087 309-1088 308-1089 307-1090 305-1090 304-1091 303-1092'],
        'faisalabad' => ['name' => 'Faisalabad', 'ur' => 'فیصل آباد', 'note' => 'Iftar in Faisalabad is about five minutes after Lahore.', 'times' => '333-1069 332-1069 331-1070 330-1071 330-1072 329-1073 328-1074 327-1075 327-1075 326-1076 325-1077 324-1078 323-1079 322-1079 321-1080 320-1081 319-1082 318-1083 317-1083 316-1084 315-1085 314-1086 313-1086 312-1087 310-1088 309-1089 308-1089 307-1090 306-1091 305-1092 303-1092'],
        'multan' => ['name' => 'Multan', 'ur' => 'ملتان', 'note' => 'Bahawalpur and Khanewal are close, but check the local timetable.', 'times' => '338-1077 338-1078 337-1078 336-1079 336-1080 335-1081 334-1082 333-1083 333-1083 332-1084 331-1085 330-1086 329-1086 328-1087 327-1088 326-1089 325-1089 324-1090 323-1091 322-1092 321-1092 320-1093 319-1094 318-1094 317-1095 316-1096 315-1096 314-1097 313-1098 312-1098 310-1099'],
        'peshawar' => ['name' => 'Peshawar', 'ur' => 'پشاور', 'note' => 'Peshawar is west of Islamabad, so both sehri and iftar come about five minutes later.', 'times' => '340-1071 340-1072 339-1073 338-1074 337-1075 336-1076 336-1077 335-1078 334-1079 333-1080 332-1081 331-1082 330-1082 329-1083 328-1084 327-1085 326-1086 324-1087 323-1088 322-1089 321-1089 320-1090 319-1091 317-1092 316-1093 315-1094 314-1094 312-1095 311-1096 310-1097 308-1098'],
        'quetta' => ['name' => 'Quetta', 'ur' => 'کوئٹہ', 'note' => 'Quetta is far to the west, so its times are among the latest in this list.', 'times' => '356-1095 356-1096 355-1097 354-1097 354-1098 353-1099 352-1100 352-1101 351-1101 350-1102 349-1103 348-1104 347-1105 346-1105 346-1106 345-1107 344-1108 343-1108 342-1109 341-1110 340-1110 339-1111 338-1112 336-1113 335-1113 334-1114 333-1115 332-1115 331-1116 330-1117 329-1117'],
    ];

    /** @return array<int, array{date: CarbonImmutable, roza: int, sehri: string, iftar: string}> */
    public static function days(string $city): array
    {
        $from = CarbonImmutable::parse(self::TIMES_FROM);
        $start = CarbonImmutable::parse(self::START);
        $out = [];
        foreach (explode(' ', self::CITIES[$city]['times']) as $i => $pair) {
            [$sehri, $iftar] = array_map('intval', explode('-', $pair));
            $date = $from->addDays($i);
            $roza = (int) $start->diffInDays($date, false) + 1;
            if ($roza >= 1 && $roza <= 30) {
                $out[] = ['date' => $date, 'roza' => $roza, 'sehri' => self::clock($sehri), 'iftar' => self::clock($iftar)];
            }
        }

        return $out;
    }

    public static function clock(int $minutes): string
    {
        return sprintf('%d:%02d %s', ($minutes / 60 % 12) ?: 12, $minutes % 60, $minutes < 720 ? 'am' : 'pm');
    }
}
