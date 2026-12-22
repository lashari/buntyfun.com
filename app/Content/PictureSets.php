<?php

namespace App\Content;

/**
 * Picture pages (/pictures/{set}): our own designs and wording, one JPG per line in public/images/pictures/{set}/{file}.jpg.
 * Item: [file, group, language, small heading, text]. Pictures are drawn by ~/Desktop/BuntyFun/picture-maker.
 * Urdu items show only when the set's 'urdu_ok' is true (a native reader has checked them).
 */
class PictureSets
{
    public const SETS = [
        'new-year-images' => [
            'name' => 'New Year Images', 'emoji' => '🎆', 'sub' => '2027 pictures with quotes', 'urdu_ok' => true,
            'h1' => 'Happy New Year 2027 Images with Quotes',
            'title' => 'Happy New Year 2027 Images with Quotes, Free Download | BuntyFun',
            'description' => 'Free Happy New Year 2027 images with quotes, wishes and duas. Download for WhatsApp status or add your own name to the picture. No sign-up.',
            'intro' => 'Pictures for the night of 31 December and the first days of January. Download one, put your name on it, or send it straight to a chat. We designed and wrote all of them ourselves, so you can share them freely.',
            'groups' => ['quotes' => 'New Year quotes images', 'family' => 'New Year images for family and work', 'funny' => 'Funny New Year images', 'dua' => 'New Year images with a prayer', 'urdu' => 'New Year images in Urdu (نیا سال مبارک)'],
            'tips' => ['Send your picture a little before midnight. Networks are slow at 12:00 exactly.', 'Use the status size for WhatsApp status and Instagram stories. It fills the whole screen.', 'A picture with a name on it gets a reply more often than a plain forward.'],
            'links' => [['New Year wishes to copy', '/new-year-wishes'], ['New Year card maker', '/fun/new-year-card-maker'], ['New Year countdown', '/fun/new-year-countdown']],
            'items' => [
                ['turn-the-page-2027', 'quotes', 'en', 'Happy New Year 2027', 'Turn the page. The next chapter is yours to write.'],
                ['365-empty-pages', 'quotes', 'en', 'Hello 2027', '365 empty pages. Fill them with days you will want to remember.'],
                ['small-steps', 'quotes', 'en', 'New Year 2027', 'Small steps every day go further than one big promise in January.'],
                ['start-where-you-are', 'quotes', 'en', 'Happy New Year', 'Start where you are. January never asked for perfect.'],
                ['forgive-last-year', 'quotes', 'en', 'Goodbye 2026', 'Forgive last year. It was teaching you something.'],
                ['new-sunrise', 'quotes', 'en', 'Happy New Year 2027', 'Same sky, new sunrise. Go and meet it.'],
                ['good-people', 'quotes', 'en', 'Happy New Year 2027', 'May your year be full of good people and unhurried evenings.'],
                ['be-the-reason', 'quotes', 'en', 'Hello 2027', 'Be the reason someone calls this a good year.'],
                ['keep-the-lessons', 'quotes', 'en', 'New Year 2027', 'Keep the lessons. Leave the weight.'],
                ['quiet-courage', 'quotes', 'en', 'Happy New Year', 'Not every new beginning is loud. Some start with a quiet "I will try again."'],
                ['time-is-the-gift', 'quotes', 'en', 'Happy New Year 2027', 'The best thing you can give anyone this year is your time.'],
                ['plant-something', 'quotes', 'en', 'Hello 2027', 'Plant something this January. Be patient. Be amazed by June.'],
                ['count-the-smiles', 'quotes', 'en', 'Happy New Year 2027', 'Count your smiles this year, and lose track.'],
                ['one-brave-thing', 'quotes', 'en', 'New Year 2027', 'Do one brave thing this month. Then see who you become.'],
                ['midnight-hope', 'quotes', 'en', 'Happy New Year 2027', 'At midnight the whole world makes a wish. Mine is for you.'],
                ['family-one-table', 'family', 'en', 'Happy New Year 2027', 'One table, one family, one more year of blessings.'],
                ['for-parents', 'family', 'en', 'Happy New Year, Ammi and Abbu', 'Everything good in my year began in your home.'],
                ['for-friends', 'family', 'en', 'Happy New Year, my friend', 'New year, same us. I would not change a thing.'],
                ['for-colleagues', 'family', 'en', 'Happy New Year 2027', 'Wishing you a year of good work, good health and early finishes.'],
                ['for-customers', 'family', 'en', 'Happy New Year 2027', 'Thank you for your trust in 2026. We look forward to serving you this year.'],
                ['funny-diet', 'funny', 'en', 'New Year 2027', 'My diet starts tomorrow. Tomorrow starts next week.'],
                ['funny-gym', 'funny', 'en', 'Happy New Year', 'Dear gym, see you on the 1st. Goodbye on the 9th.'],
                ['funny-writing-2026', 'funny', 'en', 'Happy New Year 2027', 'See you all in March, when I finally stop writing 2026.'],
                ['funny-chai', 'funny', 'en', 'New Year resolution', 'Drink less chai. Just kidding. Put the kettle on.'],
                ['funny-midnight', 'funny', 'en', 'Happy New Year 2027', 'I stayed up until midnight to make sure the old year really left.'],
                ['prayer-peace', 'dua', 'en', 'A prayer for 2027', 'May Allah fill your home with peace, your work with barakah and your heart with ease.'],
                ['prayer-parents', 'dua', 'en', 'A prayer for 2027', 'May Allah keep our parents healthy and let us serve them well this year.'],
                ['prayer-forgive', 'dua', 'en', 'A prayer for 2027', 'O Allah, forgive what is behind us and bless what is ahead of us. Ameen.'],
                ['prayer-better', 'dua', 'en', 'A prayer for 2027', 'May each day of this year bring you closer to Allah than the day before it.'],
                ['prayer-safe', 'dua', 'en', 'A prayer for 2027', 'May Allah protect everyone you love, near and far. Ameen.'],
                ['urdu-khushiyan', 'urdu', 'ur', 'نیا سال مبارک', 'اللہ کرے یہ سال آپ کے گھر ڈھیروں خوشیاں لائے۔'],
                ['urdu-nai-umeed', 'urdu', 'ur', 'نیا سال مبارک', 'پرانے غم وہیں چھوڑ آئیں، نیا سال نئی امید کا نام ہے۔'],
                ['urdu-khwahish', 'urdu', 'ur', 'نیا سال مبارک', 'دعا ہے کہ اس سال آپ کی ہر نیک خواہش پوری ہو۔'],
                ['urdu-rishtay', 'urdu', 'ur', 'نیا سال مبارک', 'سال بدلتے رہیں، رشتے سلامت رہیں۔'],
                ['urdu-pehli-dua', 'urdu', 'ur', 'نیا سال مبارک', 'نئے سال کی پہلی دعا آپ کے نام۔'],
                ['urdu-achay-log', 'urdu', 'ur', 'نیا سال مبارک', 'وقت گزر جاتا ہے، اچھے لوگ یاد رہتے ہیں۔'],
                ['urdu-ammi-abbu', 'urdu', 'ur', 'نیا سال مبارک', 'امی ابو کی دعائیں ساتھ ہوں تو ہر سال اچھا ہے۔'],
                ['urdu-sehat-sukoon', 'urdu', 'ur', 'نیا سال مبارک', 'اللہ آپ کو صحت، سکون اور رزق میں برکت عطا فرمائے۔'],
                ['urdu-dosti', 'urdu', 'ur', 'نیا سال مبارک', 'سال نیا ہے، دوستی وہی پرانی ہے۔'],
                ['urdu-khair-ka-saal', 'urdu', 'ur', 'نیا سال مبارک', 'یا اللہ! یہ سال ہم سب کے لیے خیر کا سال بنا دے۔ آمین'],
            ],
        ],
        'ramadan-mubarak-images' => [
            'name' => 'Ramadan Mubarak Images', 'emoji' => '🌙', 'sub' => 'Pictures with wishes and duas', 'urdu_ok' => true,
            'h1' => 'Ramadan Mubarak Images',
            'title' => 'Ramadan Mubarak Images 2027 with Dua, Free Download | BuntyFun',
            'description' => 'Free Ramadan Mubarak images for WhatsApp with wishes, prayers and the iftar dua. Download, use as a status, or add your own name. No sign-up.',
            'intro' => 'Ramadan pictures for family groups, status and iftar invitations. Download one as it is or add your name. The prayers are personal wishes in simple words; where a picture shows a dua from hadith, the source is written on it.',
            'groups' => ['wishes' => 'Ramadan Mubarak images', 'dua' => 'Ramadan images with a prayer', 'iftar' => 'Sehri and iftar images', 'nights' => 'Last ten nights images', 'urdu' => 'Ramadan images in Urdu (رمضان مبارک)'],
            'tips' => ['Many people send Ramadan wishes on the evening the moon is sighted, so keep your picture ready a day early.', 'For an iftar invitation, send the picture first and the time and address as text.', 'In the last ten nights keep messages short. People are busy with worship.'],
            'links' => [['Ramadan calendar 2027', '/ramadan-calendar'], ['Ramadan messages to copy', '/ramadan-mubarak-messages'], ['Sehri and iftar dua', '/sehri-iftar-dua']],
            'items' => [
                ['mercy-at-your-door', 'wishes', 'en', 'Ramadan Mubarak', 'The month of mercy is at your door. Welcome it with a clean heart.'],
                ['family-ramadan', 'wishes', 'en', 'Ramadan Mubarak', 'To you and your family: a month of peace, patience and full tables.'],
                ['light-in-your-home', 'wishes', 'en', 'Ramadan Kareem', 'May the light of this month stay in your home all year.'],
                ['slow-down', 'wishes', 'en', 'Ramadan Mubarak', 'Eat less. Rush less. Pray more. Forgive everyone.'],
                ['far-from-home', 'wishes', 'en', 'Ramadan Mubarak', 'To everyone fasting far from home: you are in our duas.'],
                ['first-roza', 'wishes', 'en', 'First roza', 'To every child keeping a first fast this year: we are proud of you.'],
                ['prayer-accept', 'dua', 'en', 'Ramadan prayer', 'May Allah accept your fasts, your prayers and the good you do in secret.'],
                ['prayer-forgiveness', 'dua', 'en', 'Ramadan prayer', 'O Allah, let us leave this month forgiven. Ameen.'],
                ['prayer-sick', 'dua', 'en', 'Ramadan prayer', 'May Allah heal those who wish to fast and cannot. Ameen.'],
                ['prayer-departed', 'dua', 'en', 'Ramadan prayer', 'May Allah have mercy on those who sat at our table last Ramadan.'],
                ['iftar-dua', 'iftar', 'ar', 'Dua when breaking the fast', 'ذَهَبَ الظَّمَأُ وَابْتَلَّتِ الْعُرُوقُ وَثَبَتَ الأَجْرُ إِنْ شَاءَ اللَّهُ', 'Thirst has gone, the veins are moist, and the reward is certain, if Allah wills. (Sunan Abi Dawud 2357)'],
                ['iftar-invitation', 'iftar', 'en', 'Iftar at our place', 'Bring your family. We will bring the dates, the pakoras and the chai.'],
                ['share-your-iftar', 'iftar', 'en', 'Ramadan Mubarak', 'Send one plate next door before you sit down for iftar.'],
                ['sehri-time', 'iftar', 'en', 'Sehri time', 'Wake up, neighbours. The paratha is hot and the clock is running.'],
                ['seek-the-night', 'nights', 'en', 'The last ten nights', 'One of these nights is better than a thousand months. Do not sleep through it.'],
                ['remember-me', 'nights', 'en', 'The last ten nights', 'When you raise your hands tonight, please remember me too.'],
                ['urdu-rehmat', 'urdu', 'ur', 'رمضان مبارک', 'رحمتوں کا مہینہ آپ کے گھر برکتیں لائے۔'],
                ['urdu-rozay-qabool', 'urdu', 'ur', 'رمضان مبارک', 'اللہ آپ کے روزے اور عبادتیں قبول فرمائے۔ آمین'],
                ['urdu-dastarkhwan', 'urdu', 'ur', 'رمضان مبارک', 'اللہ آپ کے دسترخوان میں برکت اور دلوں میں محبت دے۔'],
                ['urdu-maafi', 'urdu', 'ur', 'رمضان مبارک', 'رمضان سے پہلے دل صاف کر لیں، مجھے بھی معاف کر دیجیے۔'],
                ['urdu-duaon-mein', 'urdu', 'ur', 'رمضان مبارک', 'افطار کے وقت دعاؤں میں ہمیں بھی یاد رکھیے۔'],
                ['urdu-chaand', 'urdu', 'ur', 'رمضان کا چاند مبارک', 'چاند نظر آ گیا، رحمتوں کا موسم آ گیا۔'],
                ['urdu-sehri', 'urdu', 'ur', 'سحری کا وقت', 'اٹھیے، سحری میں برکت ہے۔'],
                ['urdu-aakhri-ashra', 'urdu', 'ur', 'آخری عشرہ', 'یا اللہ! ہمیں ان راتوں کی برکتوں سے محروم نہ رکھنا۔'],
            ],
        ],
        'shab-e-barat-images' => [
            'name' => 'Shab e Barat Images', 'emoji' => '🕯️', 'sub' => 'Wishes and quiet prayers', 'urdu_ok' => true,
            'h1' => 'Shab e Barat Wishes and Images',
            'title' => 'Shab e Barat 2027 Wishes and Images in Urdu & English | BuntyFun',
            'description' => 'Shab e Barat 2027 wishes and free images for WhatsApp: asking forgiveness, prayers for parents and loved ones. Expected on the night of 23 January.',
            'intro' => 'In Pakistan, Shab e Barat 2027 is expected around the night of Saturday 23 January, depending on the moon. Many families spend the evening in prayer and ask one another for forgiveness. These pictures carry our own simple prayers. They are not quotations from hadith.',
            'groups' => ['wishes' => 'Shab e Barat images', 'urdu' => 'Shab e Barat images in Urdu (شبِ برات)'],
            'tips' => ['A personal line asking for forgiveness means more than a forwarded picture.', 'How people observe this night differs between scholars and families. Keep messages gentle.', 'The date follows the moon. Check the local announcement in the second week of January.'],
            'links' => [['Shab e Barat messages to copy', '/fun/shab-e-barat-messages'], ['Ramadan calendar 2027', '/ramadan-calendar'], ['Ramadan Mubarak images', '/pictures/ramadan-mubarak-images'], ['Duas with sources', '/duas']],
            'items' => [
                ['forgive-me', 'wishes', 'en', 'Shab e Barat', 'If I ever hurt you, knowingly or not, please forgive me tonight.'],
                ['quiet-night', 'wishes', 'en', 'Shab e Barat Mubarak', 'A quiet night, a clean heart, and a long list of people to pray for.'],
                ['for-the-departed', 'wishes', 'en', 'Shab e Barat', 'Tonight, a prayer for those who are no longer with us.'],
                ['mercy-tonight', 'wishes', 'en', 'Shab e Barat Mubarak', 'May Allah forgive us, our parents and everyone we love. Ameen.'],
                ['remember-me', 'wishes', 'en', 'Shab e Barat', 'Remember me in your prayers tonight. I will remember you in mine.'],
                ['ramadan-is-near', 'wishes', 'en', 'Shab e Barat Mubarak', 'Ramadan is only two weeks away. May Allah let us reach it.'],
                ['urdu-maafi', 'urdu', 'ur', 'شبِ برات مبارک', 'اگر کبھی میری کسی بات سے دل دکھا ہو تو معاف کر دیجیے۔'],
                ['urdu-maghfirat', 'urdu', 'ur', 'شبِ برات', 'یا اللہ! ہماری، ہمارے والدین اور سب پیاروں کی مغفرت فرما۔ آمین'],
                ['urdu-dua', 'urdu', 'ur', 'شبِ برات مبارک', 'آج کی رات دعاؤں میں ہمیں بھی یاد رکھیے۔'],
                ['urdu-ramzan-qareeb', 'urdu', 'ur', 'شبِ برات مبارک', 'رمضان قریب ہے، اللہ ہمیں خیریت سے رمضان تک پہنچائے۔'],
            ],
        ],
        'jumma-mubarak-images' => [
            'name' => 'Jumma Mubarak Images', 'emoji' => '🕌', 'sub' => 'New ones for every Friday', 'urdu_ok' => true,
            'h1' => 'Jumma Mubarak Images',
            'title' => 'Jumma Mubarak Images with Dua in Urdu & English, Free | BuntyFun',
            'description' => 'Free Jumma Mubarak images for WhatsApp and status with short prayers for family and friends. Download, or add your own name to the picture.',
            'intro' => 'Friday pictures for the family group, with short prayers in our own words. Download one for WhatsApp, use the status size, or put your name on it.',
            'groups' => ['wishes' => 'Jumma Mubarak images with a prayer', 'urdu' => 'Jumma Mubarak images in Urdu (جمعہ مبارک)'],
            'tips' => ['Send it on Friday morning, well before the prayer.', 'Choose a different picture each week. Family groups notice repeats.', 'Reading Surah al-Kahf on Friday is a common practice. A picture can be a gentle reminder.'],
            'links' => [['Jumma messages to copy', '/fun/jumma-mubarak-messages'], ['Duas with sources', '/duas'], ['Read the Quran', '/quran']],
            'items' => [
                ['peaceful-friday', 'wishes', 'en', 'Jumma Mubarak', 'May this Friday bring peace to your home and rest to your heart.'],
                ['prayers-answered', 'wishes', 'en', 'Jumma Mubarak', 'May Allah answer the prayer you have not told anyone about.'],
                ['for-parents', 'wishes', 'en', 'Jumma Mubarak', 'A Friday prayer for our parents: health, ease and long life in goodness.'],
                ['surah-kahf', 'wishes', 'en', 'Jumma Mubarak', 'A gentle reminder: Surah al-Kahf, and a prayer for a friend.'],
                ['send-salawat', 'wishes', 'en', 'Jumma Mubarak', 'Send blessings upon the Prophet ﷺ today, again and again.'],
                ['barakah-in-rizq', 'wishes', 'en', 'Jumma Mubarak', 'May Allah put barakah in your time, your work and your rizq.'],
                ['forgive-today', 'wishes', 'en', 'Jumma Mubarak', 'Forgive someone before the prayer today. Your heart will feel lighter.'],
                ['for-the-sick', 'wishes', 'en', 'Jumma Mubarak', 'A Friday prayer for everyone who is unwell. May Allah grant them full health.'],
                ['urdu-sukoon', 'urdu', 'ur', 'جمعہ مبارک', 'اللہ آپ کے گھر میں سکون اور دل میں اطمینان عطا فرمائے۔'],
                ['urdu-durood', 'urdu', 'ur', 'جمعہ مبارک', 'آج درود شریف کثرت سے پڑھیے۔'],
                ['urdu-duain-qabool', 'urdu', 'ur', 'جمعہ مبارک', 'اللہ آپ کی وہ دعا بھی قبول کرے جو آپ نے کسی کو نہیں بتائی۔'],
                ['urdu-walidain', 'urdu', 'ur', 'جمعہ مبارک', 'یا اللہ! ہمارے والدین کو صحت اور لمبی عمر عطا فرما۔ آمین'],
                ['urdu-rizq', 'urdu', 'ur', 'جمعہ مبارک', 'اللہ آپ کے رزق، وقت اور اولاد میں برکت دے۔'],
                ['urdu-beemar', 'urdu', 'ur', 'جمعہ مبارک', 'یا اللہ! تمام بیماروں کو شفا عطا فرما۔ آمین'],
                ['urdu-maaf', 'urdu', 'ur', 'جمعہ مبارک', 'آج کسی کو معاف کر دیجیے، دل ہلکا ہو جائے گا۔'],
                ['urdu-yaad', 'urdu', 'ur', 'جمعہ مبارک', 'جمعے کی دعاؤں میں ہمیں بھی یاد رکھیے۔'],
            ],
        ],
        'eid-mubarak-images' => [
            'name' => 'Eid Mubarak Images', 'emoji' => '✨', 'sub' => 'Eid and Chand Raat pictures', 'urdu_ok' => true,
            'h1' => 'Eid Mubarak and Chand Raat Images',
            'title' => 'Eid Mubarak Images 2027 and Chand Raat Pictures, Free | BuntyFun',
            'description' => 'Free Eid Mubarak and Chand Raat images for WhatsApp in English and Urdu. Download, use as a status, or add your own name to the picture.',
            'intro' => 'Pictures for Chand Raat and the three days of Eid. In Pakistan, Eid ul-Fitr 2027 is expected around 10 March, depending on the moon.',
            'groups' => ['wishes' => 'Eid Mubarak images', 'chand' => 'Chand Raat Mubarak images', 'urdu' => 'Eid images in Urdu (عید مبارک)'],
            'tips' => ['Send Chand Raat pictures only after the moon is announced.', 'For elders, a call on Eid morning comes first. The picture can follow.', 'Put your family name on one picture and send it from the whole house.'],
            'links' => [['Eid messages to copy', '/eid-mubarak-messages'], ['Eid card maker', '/fun/greeting-card-maker'], ['Zakat calculator', '/zakat-calculator']],
            'items' => [
                ['family-eid', 'wishes', 'en', 'Eid Mubarak', 'From our home to yours: joy, sweets and a door that is always open.'],
                ['accept-from-us', 'wishes', 'en', 'Eid Mubarak', 'May Allah accept it from us and from you.'],
                ['far-away-eid', 'wishes', 'en', 'Eid Mubarak', 'Eid is a little quieter without you. Come home soon.'],
                ['sheer-khurma', 'wishes', 'en', 'Eid Mubarak', 'The sheer khurma is ready. Where are you?'],
                ['eidi', 'wishes', 'en', 'Eid Mubarak', 'Dear elders, the queue for Eidi starts here.'],
                ['remember-neighbours', 'wishes', 'en', 'Eid Mubarak', 'Let no neighbour spend this Eid alone.'],
                ['chand-raat', 'chand', 'en', 'Chand Raat Mubarak', 'The moon is here, the mehndi is wet, and nobody is sleeping tonight.'],
                ['chand-raat-prayer', 'chand', 'en', 'Chand Raat Mubarak', 'Thank you, Allah, for letting us complete this month.'],
                ['urdu-eid-ghar', 'urdu', 'ur', 'عید مبارک', 'اللہ آپ کے گھر کو عید کی خوشیوں سے بھر دے۔'],
                ['urdu-taqabbal', 'urdu', 'ur', 'عید مبارک', 'اللہ ہماری اور آپ کی عبادتیں قبول فرمائے۔'],
                ['urdu-pardes', 'urdu', 'ur', 'عید مبارک', 'جو اپنوں سے دور ہیں، انہیں بھی عید مبارک۔'],
                ['urdu-eidi', 'urdu', 'ur', 'عید مبارک', 'عید مبارک! ہماری عیدی کہاں ہے؟'],
                ['urdu-chand-raat', 'urdu', 'ur', 'چاند رات مبارک', 'چاند بھی آ گیا، اب آپ بھی گھر آ جائیے۔'],
                ['urdu-galay', 'urdu', 'ur', 'عید مبارک', 'گلے ملیے، گلے شکوے بھول جائیے۔'],
            ],
        ],
        'happy-birthday-images' => [
            'name' => 'Birthday Images', 'emoji' => '🎂', 'sub' => 'Free birthday pictures', 'urdu_ok' => true,
            'h1' => 'Happy Birthday Images',
            'title' => 'Happy Birthday Images: Free Pictures to Download & Share | BuntyFun',
            'description' => 'Free happy birthday images for friends, sisters, brothers, parents and partners. Download, or add a name to the picture. No sign-up needed.',
            'intro' => 'Birthday pictures for the people you like most. Add their name, download, and send it at midnight if you can stay awake.',
            'groups' => ['family' => 'Birthday images for family', 'friends' => 'Birthday images for friends', 'urdu' => 'Birthday images in Urdu (سالگرہ مبارک)'],
            'tips' => ['Add the name. It takes five seconds and makes all the difference.', 'Use the status size if you want to post it as a story.', 'Pair the picture with one memory in your own words.'],
            'links' => [['Birthday cake with name', '/fun/birthday-cake-with-name'], ['Birthday wishes to copy', '/birthday-wishes'], ['Birthday wishes in Urdu', '/birthday-wishes/urdu']],
            'items' => [
                ['for-mother', 'family', 'en', 'Happy Birthday, Mum', 'You made every birthday of mine special. Today is finally yours.'],
                ['for-father', 'family', 'en', 'Happy Birthday, Dad', 'You fixed everything, including my bad days.'],
                ['for-sister', 'family', 'en', 'Happy Birthday, sister', 'You know all my secrets, so today I will be very nice to you.'],
                ['for-brother', 'family', 'en', 'Happy Birthday, brother', 'One year older. Still borrowing my charger.'],
                ['for-daughter', 'family', 'en', 'Happy Birthday, princess', 'Our home became brighter the day you arrived.'],
                ['for-son', 'family', 'en', 'Happy Birthday, champ', 'Grow tall, stay kind, and keep asking why.'],
                ['for-best-friend', 'friends', 'en', 'Happy Birthday', 'You are my favourite person to laugh with at the wrong time.'],
                ['for-friend', 'friends', 'en', 'Happy Birthday', 'May this year be as good as the cake.'],
                ['for-partner', 'friends', 'en', 'Happy Birthday, my love', 'Another year of you. I am the lucky one.'],
                ['late-birthday', 'friends', 'en', 'Happy late birthday', 'I am late. The cake is not. It was delicious.'],
                ['urdu-salgirah', 'urdu', 'ur', 'سالگرہ مبارک', 'اللہ آپ کو لمبی عمر، صحت اور ڈھیروں خوشیاں دے۔'],
                ['urdu-behan', 'urdu', 'ur', 'سالگرہ مبارک پیاری بہن', 'تم گھر کی رونق ہو، ہمیشہ ہنستی رہو۔'],
                ['urdu-bhai', 'urdu', 'ur', 'سالگرہ مبارک بھائی', 'اللہ تمہیں ہر قدم پر کامیاب کرے۔'],
                ['urdu-dost', 'urdu', 'ur', 'سالگرہ مبارک میرے دوست', 'عمر بڑھ گئی، شرارتیں وہی رہیں۔'],
            ],
        ],
    ];

    public static function url(string $set): string
    {
        return route('pictures.show', $set);
    }

    public static function file(string $set, string $file): string
    {
        return "images/pictures/$set/$file.jpg";
    }

    /** Pictures a visitor may see: Urdu only after the native check. @return array<int, array> */
    public static function items(string $set): array
    {
        $s = self::SETS[$set];

        return array_values(array_filter($s['items'], fn ($i) => $i[2] !== 'ur' || $s['urdu_ok']));
    }

    /** Alt text: what the picture says, for people and image search. */
    public static function alt(string $set, array $item): string
    {
        return trim($item[3].' picture: '.($item[2] === 'ar' ? $item[5] : $item[4]));
    }
}
