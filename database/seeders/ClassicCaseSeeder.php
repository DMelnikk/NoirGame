<?php

namespace Database\Seeders;

use App\Enums\CaseStatus;
use App\Enums\ClueType;
use App\Enums\KnowledgeSource;
use App\Models\CaseFile;
use App\Models\Suspect;
use App\Models\TimelineEvent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClassicCaseSeeder extends Seeder
{
    private const string TITLE = 'Death at the Hotel Astoria';

    /** @var array{en: string, ro: string, ru: string} */
    private const array STUDY = ['en' => "Leon's study", 'ro' => 'Biroul lui Leon', 'ru' => 'Кабинет Леона'];

    /** @var array{en: string, ro: string, ru: string} */
    private const array SERVICE_STAIRS = ['en' => 'Service stairs', 'ro' => 'Scara de serviciu', 'ru' => 'Служебная лестница'];

    /**
     * Seed one hand-written case in all game locales.
     */
    public function run(): void
    {
        if (CaseFile::where('title->en', self::TITLE)->exists()) {
            return;
        }

        DB::transaction(function (): void {
            $caseFile = $this->createCaseFile();
            $suspects = $this->createSuspects($caseFile);
            $events = $this->createTimeline($caseFile);

            $this->attachKnowledge($suspects, $events);
            $this->createClues($caseFile, $suspects);
        });
    }

    private function createCaseFile(): CaseFile
    {
        return CaseFile::create([
            'status' => CaseStatus::Ready,
            'title' => [
                'en' => self::TITLE,
                'ro' => 'Moarte la hotelul Astoria',
                'ru' => 'Смерть в отеле «Астория»',
            ],
            'setting' => [
                'en' => 'Chișinău, November 1938. A cold rain is falling on Alexandru cel Bun Street. In the ballroom of the Hotel Astoria the city\'s wine merchants are holding a charity ball, and the jazz band plays until midnight.',
                'ro' => 'Chișinău, noiembrie 1938. O ploaie rece cade pe strada Alexandru cel Bun. În sala de bal a hotelului Astoria, negustorii de vin ai orașului dau un bal de binefacere, iar orchestra de jazz cântă până la miezul nopții.',
                'ru' => 'Кишинёв, ноябрь 1938 года. На улицу Александра Доброго падает холодный дождь. В бальном зале отеля «Астория» виноторговцы города дают благотворительный бал, и джаз-оркестр играет до полуночи.',
            ],
            'victim_name' => ['en' => 'Leon Albu', 'ro' => 'Leon Albu', 'ru' => 'Леон Албу'],
            'cause_of_death' => [
                'en' => 'Blow to the head with a heavy object',
                'ro' => 'Lovitură în cap cu un obiect greu',
                'ru' => 'Удар по голове тяжёлым предметом',
            ],
            'time_of_death' => '1938-11-19 23:14:00',
            'crime_scene' => [
                'en' => 'The victim\'s private study upstairs in the hotel',
                'ro' => 'Biroul privat al victimei, la etajul de sus al hotelului',
                'ru' => 'Личный кабинет жертвы на верхнем этаже отеля',
            ],
            'solution_summary' => [
                'en' => 'Victor Moraru, the victim\'s secretary, had been forging Leon Albu\'s signature on promissory notes to pay for his mother\'s treatment in a Vienna sanatorium. That evening Leon found the forgeries in the ledger. At 23:10 Victor went up the service stairs, and when Leon threatened to call the police, he struck him with a bronze statuette at 23:14. He wiped the statuette and returned to the lobby, claiming he had been on the telephone. The hotel switchboard log shows his call lasted only three minutes.',
                'ro' => 'Victor Moraru, secretarul victimei, falsifica semnătura lui Leon Albu pe cambii ca să plătească tratamentul mamei sale într-un sanatoriu din Viena. În acea seară, Leon a descoperit falsurile în registrul contabil. La 23:10 Victor a urcat pe scara de serviciu, iar când Leon l-a amenințat cu poliția, l-a lovit cu o statuetă de bronz la 23:14. A șters statueta și s-a întors în hol, pretinzând că vorbise la telefon. Registrul centralei telefonice a hotelului arată că apelul său a durat doar trei minute.',
                'ru' => 'Виктор Морару, секретарь жертвы, подделывал подпись Леона Албу на векселях, чтобы оплатить лечение матери в венском санатории. В тот вечер Леон обнаружил подделки в бухгалтерской книге. В 23:10 Виктор поднялся по служебной лестнице и, когда Леон пригрозил ему полицией, в 23:14 ударил его бронзовой статуэткой. Он вытер статуэтку и вернулся в холл, утверждая, что всё это время говорил по телефону. Журнал гостиничного коммутатора показывает, что разговор длился всего три минуты.',
            ],
        ]);
    }

    /**
     * @return array<string, Suspect>
     */
    private function createSuspects(CaseFile $caseFile): array
    {
        return [
            'elena' => $caseFile->suspects()->create([
                'name' => ['en' => 'Elena Albu', 'ro' => 'Elena Albu', 'ru' => 'Елена Албу'],
                'age' => 38,
                'occupation' => [
                    'en' => 'Patron of the city theatre',
                    'ro' => 'Patroană a teatrului orășenesc',
                    'ru' => 'Меценатка городского театра',
                ],
                'relationship_to_victim' => ['en' => 'Wife', 'ro' => 'Soția', 'ru' => 'Жена'],
                'public_bio' => [
                    'en' => 'Married Leon fifteen years ago. Known in Chișinău for her charity work and her cold, polite smile.',
                    'ro' => 'S-a căsătorit cu Leon acum cincisprezece ani. Cunoscută în Chișinău pentru acțiunile ei de caritate și zâmbetul ei rece și politicos.',
                    'ru' => 'Вышла замуж за Леона пятнадцать лет назад. В Кишинёве известна благотворительностью и холодной вежливой улыбкой.',
                ],
                'personality' => 'Proud, controlled and sarcastic. Hates being pitied. Lies smoothly about small things, but loses her composure when her lover is mentioned.',
                'composure' => 7,
                'is_murderer' => false,
                'secret' => 'She has a lover in Bucharest and asked Leon for a divorce that evening. He refused and threatened to leave her without a penny.',
                'alibi_claim' => 'I never left the ballroom the whole evening.',
                'alibi_truth' => 'She went up to Leon\'s study at 22:45, argued with him about the divorce and returned to the ballroom at 22:55. After that she danced until the body was found.',
            ]),
            'andrei' => $caseFile->suspects()->create([
                'name' => ['en' => 'Andrei Rusu', 'ro' => 'Andrei Rusu', 'ru' => 'Андрей Русу'],
                'age' => 45,
                'occupation' => [
                    'en' => 'Co-owner of the Albu & Rusu winery',
                    'ro' => 'Coproprietar al cramei Albu & Rusu',
                    'ru' => 'Совладелец винодельни «Албу и Русу»',
                ],
                'relationship_to_victim' => ['en' => 'Business partner', 'ro' => 'Partener de afaceri', 'ru' => 'Деловой партнёр'],
                'public_bio' => [
                    'en' => 'Built the winery together with Leon twenty years ago. A loud man who likes cards, cigars and good wine.',
                    'ro' => 'A construit crama împreună cu Leon acum douăzeci de ani. Un om zgomotos, căruia îi plac cărțile de joc, trabucurile și vinul bun.',
                    'ru' => 'Двадцать лет назад вместе с Леоном основал винодельню. Шумный человек, любит карты, сигары и хорошее вино.',
                ],
                'personality' => 'Hot-tempered and loud, but honest at heart. Gets defensive and angry when accused, then calms down and talks too much.',
                'composure' => 4,
                'is_murderer' => false,
                'secret' => 'He is secretly negotiating to sell his share of the winery to a competitor from Odessa, behind Leon\'s back.',
                'alibi_claim' => 'After the argument with Leon I went to the card room and played until the body was found.',
                'alibi_truth' => 'True. He played cards in the smoking room from 22:40 until 00:15, and four players can confirm it.',
            ]),
            'sofia' => $caseFile->suspects()->create([
                'name' => ['en' => 'Sofia Lungu', 'ro' => 'Sofia Lungu', 'ru' => 'София Лунгу'],
                'age' => 26,
                'occupation' => [
                    'en' => 'Jazz singer at the Hotel Astoria',
                    'ro' => 'Cântăreață de jazz la hotelul Astoria',
                    'ru' => 'Джазовая певица отеля «Астория»',
                ],
                'relationship_to_victim' => [
                    'en' => 'Protégée. Leon paid for her singing lessons',
                    'ro' => 'Protejata lui. Leon îi plătea lecțiile de canto',
                    'ru' => 'Протеже. Леон оплачивал её уроки пения',
                ],
                'public_bio' => [
                    'en' => 'Came to Chișinău from Bălți three years ago. Her voice fills the ballroom every Saturday night.',
                    'ro' => 'A venit la Chișinău din Bălți acum trei ani. Vocea ei umple sala de bal în fiecare sâmbătă seara.',
                    'ru' => 'Три года назад приехала в Кишинёв из Бельц. Каждую субботу её голос наполняет бальный зал.',
                ],
                'personality' => 'Warm and witty on stage, nervous and evasive off it. Protects her secret fiercely, but cannot stand being thought a murderer.',
                'composure' => 5,
                'is_murderer' => false,
                'secret' => 'She is Leon\'s illegitimate daughter. He had promised to acknowledge her in his will.',
                'alibi_claim' => 'I was on stage all evening.',
                'alibi_truth' => 'She finished her set at 23:05 and smoked alone at the service door until 23:25. At 23:10 she saw Victor Moraru going up the service stairs.',
            ]),
            'victor' => $caseFile->suspects()->create([
                'name' => ['en' => 'Victor Moraru', 'ro' => 'Victor Moraru', 'ru' => 'Виктор Морару'],
                'age' => 31,
                'occupation' => ['en' => 'Personal secretary', 'ro' => 'Secretar personal', 'ru' => 'Личный секретарь'],
                'relationship_to_victim' => [
                    'en' => 'Secretary, trusted with the company books',
                    'ro' => 'Secretarul lui, căruia îi încredința registrele firmei',
                    'ru' => 'Секретарь, которому он доверял бухгалтерские книги фирмы',
                ],
                'public_bio' => [
                    'en' => 'Has worked for Leon for six years. Quiet, precise, always in a grey suit. Everyone calls him reliable.',
                    'ro' => 'Lucrează pentru Leon de șase ani. Tăcut, meticulos, mereu într-un costum gri. Toți spun că e un om de încredere.',
                    'ru' => 'Работает на Леона шесть лет. Тихий, аккуратный, всегда в сером костюме. Все называют его надёжным.',
                ],
                'personality' => 'Polite, calm and helpful. Answers precisely and offers useful details to steer suspicion toward Andrei Rusu. Breaks down when confronted with the switchboard log and the ledger together.',
                'composure' => 8,
                'is_murderer' => true,
                'secret' => 'He forged Leon\'s signature on promissory notes to pay for his mother\'s treatment in a Vienna sanatorium. He killed Leon when Leon discovered it.',
                'alibi_claim' => 'From 23:00 to 23:30 I was in the lobby telephone booth, talking to the winery manager in Cricova about tomorrow\'s shipment.',
                'alibi_truth' => 'His call lasted from 23:02 to 23:05. At 23:10 he went up the service stairs to the study, killed Leon at 23:14, wiped the statuette and came back to the lobby at 23:20.',
            ]),
        ];
    }

    /**
     * @return array<string, TimelineEvent>
     */
    private function createTimeline(CaseFile $caseFile): array
    {
        return [
            'ball' => $caseFile->timelineEvents()->create([
                'happened_at' => '1938-11-19 22:00:00',
                'location' => ['en' => 'Ballroom', 'ro' => 'Sala de bal', 'ru' => 'Бальный зал'],
                'description' => [
                    'en' => 'The charity ball begins. Leon Albu gives a toast to the city\'s winemakers.',
                    'ro' => 'Începe balul de binefacere. Leon Albu ține un toast pentru vinificatorii orașului.',
                    'ru' => 'Начинается благотворительный бал. Леон Албу произносит тост за виноделов города.',
                ],
            ]),
            'argument' => $caseFile->timelineEvents()->create([
                'happened_at' => '1938-11-19 22:30:00',
                'location' => self::STUDY,
                'description' => [
                    'en' => 'Leon accuses Andrei Rusu of stealing from the winery. They shout at each other; Andrei storms out, losing a cufflink on the carpet.',
                    'ro' => 'Leon îl acuză pe Andrei Rusu că fură de la cramă. Cei doi țipă unul la altul; Andrei iese furios și își pierde un buton de manșetă pe covor.',
                    'ru' => 'Леон обвиняет Андрея Русу в краже денег винодельни. Они кричат друг на друга; Андрей в ярости уходит и теряет запонку на ковре.',
                ],
            ]),
            'cards' => $caseFile->timelineEvents()->create([
                'happened_at' => '1938-11-19 22:40:00',
                'location' => ['en' => 'Smoking room', 'ro' => 'Salonul pentru fumători', 'ru' => 'Курительная комната'],
                'description' => [
                    'en' => 'Andrei Rusu joins the card game and plays until the body is found.',
                    'ro' => 'Andrei Rusu se alătură jocului de cărți și joacă până când este găsit cadavrul.',
                    'ru' => 'Андрей Русу садится за карточный стол и играет до тех пор, пока не находят тело.',
                ],
            ]),
            'divorce' => $caseFile->timelineEvents()->create([
                'happened_at' => '1938-11-19 22:45:00',
                'location' => self::STUDY,
                'description' => [
                    'en' => 'Elena Albu asks Leon for a divorce. He laughs and refuses. She leaves at 22:55, forgetting her glass on the desk.',
                    'ro' => 'Elena Albu îi cere lui Leon divorțul. El râde și refuză. Ea pleacă la 22:55 și își uită paharul pe birou.',
                    'ru' => 'Елена Албу просит Леона о разводе. Он смеётся и отказывает. В 22:55 она уходит, забыв свой бокал на столе.',
                ],
            ]),
            'ledger' => $caseFile->timelineEvents()->create([
                'happened_at' => '1938-11-19 22:58:00',
                'location' => self::STUDY,
                'description' => [
                    'en' => 'Alone, Leon checks the ledger again and realises the forged signatures are in Victor Moraru\'s hand. He writes "V.M.?" in the margin.',
                    'ro' => 'Rămas singur, Leon verifică din nou registrul și își dă seama că semnăturile false sunt scrise de mâna lui Victor Moraru. Notează „V.M.?” pe margine.',
                    'ru' => 'Оставшись один, Леон снова проверяет бухгалтерскую книгу и понимает, что поддельные подписи сделаны рукой Виктора Морару. Он пишет на полях «V.M.?».',
                ],
            ]),
            'call' => $caseFile->timelineEvents()->create([
                'happened_at' => '1938-11-19 23:02:00',
                'location' => ['en' => 'Lobby telephone booth', 'ro' => 'Cabina telefonică din hol', 'ru' => 'Телефонная будка в холле'],
                'description' => [
                    'en' => 'Victor Moraru calls the winery in Cricova. The call ends at 23:05.',
                    'ro' => 'Victor Moraru sună la crama din Cricova. Convorbirea se încheie la 23:05.',
                    'ru' => 'Виктор Морару звонит на винодельню в Криково. Разговор заканчивается в 23:05.',
                ],
            ]),
            'stairs' => $caseFile->timelineEvents()->create([
                'happened_at' => '1938-11-19 23:10:00',
                'location' => self::SERVICE_STAIRS,
                'description' => [
                    'en' => 'Victor Moraru climbs the service stairs to the study. Sofia Lungu, smoking at the service door, sees him.',
                    'ro' => 'Victor Moraru urcă pe scara de serviciu spre birou. Sofia Lungu, care fuma la ușa de serviciu, îl vede.',
                    'ru' => 'Виктор Морару поднимается по служебной лестнице к кабинету. София Лунгу, курившая у служебной двери, видит его.',
                ],
            ]),
            'murder' => $caseFile->timelineEvents()->create([
                'happened_at' => '1938-11-19 23:14:00',
                'location' => self::STUDY,
                'description' => [
                    'en' => 'Leon confronts Victor with the forged notes and threatens to call the police. Victor strikes him with a bronze statuette. Leon\'s pocket watch breaks as he falls.',
                    'ro' => 'Leon îl pune pe Victor față în față cu cambiile false și îl amenință cu poliția. Victor îl lovește cu o statuetă de bronz. Ceasul de buzunar al lui Leon se sparge când acesta cade.',
                    'ru' => 'Леон предъявляет Виктору поддельные векселя и грозит полицией. Виктор бьёт его бронзовой статуэткой. Падая, Леон разбивает карманные часы.',
                ],
            ]),
            'cleanup' => $caseFile->timelineEvents()->create([
                'happened_at' => '1938-11-19 23:20:00',
                'location' => self::SERVICE_STAIRS,
                'description' => [
                    'en' => 'Victor wipes the statuette clean, goes down the service stairs and returns to the lobby.',
                    'ro' => 'Victor șterge statueta, coboară pe scara de serviciu și se întoarce în hol.',
                    'ru' => 'Виктор вытирает статуэтку, спускается по служебной лестнице и возвращается в холл.',
                ],
            ]),
            'body' => $caseFile->timelineEvents()->create([
                'happened_at' => '1938-11-20 00:15:00',
                'location' => self::STUDY,
                'description' => [
                    'en' => 'A waiter finds Leon Albu\'s body. The ball stops and the police are called.',
                    'ro' => 'Un chelner găsește trupul lui Leon Albu. Balul se oprește și este chemată poliția.',
                    'ru' => 'Официант находит тело Леона Албу. Бал прерывается, вызывают полицию.',
                ],
            ]),
        ];
    }

    /**
     * @param  array<string, Suspect>  $suspects
     * @param  array<string, TimelineEvent>  $events
     */
    private function attachKnowledge(array $suspects, array $events): void
    {
        $suspects['elena']->knownEvents()->attach([
            $events['ball']->id => ['source' => KnowledgeSource::Witnessed],
            $events['divorce']->id => ['source' => KnowledgeSource::Participated, 'willing_to_share' => false],
            $events['body']->id => ['source' => KnowledgeSource::Heard],
        ]);

        $suspects['andrei']->knownEvents()->attach([
            $events['ball']->id => ['source' => KnowledgeSource::Witnessed],
            $events['argument']->id => ['source' => KnowledgeSource::Participated],
            $events['cards']->id => ['source' => KnowledgeSource::Participated],
            $events['body']->id => ['source' => KnowledgeSource::Heard],
        ]);

        $suspects['sofia']->knownEvents()->attach([
            $events['ball']->id => ['source' => KnowledgeSource::Witnessed],
            $events['stairs']->id => ['source' => KnowledgeSource::Witnessed, 'willing_to_share' => false],
            $events['body']->id => ['source' => KnowledgeSource::Heard],
        ]);

        $suspects['victor']->knownEvents()->attach([
            $events['ball']->id => ['source' => KnowledgeSource::Witnessed],
            $events['argument']->id => ['source' => KnowledgeSource::Heard],
            $events['call']->id => ['source' => KnowledgeSource::Participated],
            $events['stairs']->id => ['source' => KnowledgeSource::Participated, 'willing_to_share' => false],
            $events['murder']->id => ['source' => KnowledgeSource::Participated, 'willing_to_share' => false],
            $events['cleanup']->id => ['source' => KnowledgeSource::Participated, 'willing_to_share' => false],
            $events['body']->id => ['source' => KnowledgeSource::Heard],
        ]);
    }

    /**
     * @param  array<string, Suspect>  $suspects
     */
    private function createClues(CaseFile $caseFile, array $suspects): void
    {
        $caseFile->clues()->createMany([
            [
                'type' => ClueType::Physical,
                'title' => ['en' => 'Broken pocket watch', 'ro' => 'Ceas de buzunar spart', 'ru' => 'Разбитые карманные часы'],
                'description' => [
                    'en' => 'Leon\'s gold pocket watch, its glass cracked. The hands stopped at 23:14.',
                    'ro' => 'Ceasul de aur al lui Leon, cu sticla crăpată. Acele s-au oprit la 23:14.',
                    'ru' => 'Золотые карманные часы Леона с треснувшим стеклом. Стрелки остановились на 23:14.',
                ],
                'location' => self::STUDY,
            ],
            [
                'type' => ClueType::Physical,
                'title' => ['en' => 'Bronze statuette', 'ro' => 'Statuetă de bronz', 'ru' => 'Бронзовая статуэтка'],
                'description' => [
                    'en' => 'A heavy bronze statuette of a horseman, with blood at its base. It has been wiped clean of fingerprints.',
                    'ro' => 'O statuetă grea de bronz înfățișând un călăreț, cu sânge pe soclu. Amprentele au fost șterse.',
                    'ru' => 'Тяжёлая бронзовая статуэтка всадника, на подставке кровь. Отпечатки пальцев стёрты.',
                ],
                'location' => self::STUDY,
            ],
            [
                'type' => ClueType::Physical,
                'title' => ['en' => 'Cufflink with initials', 'ro' => 'Buton de manșetă cu inițiale', 'ru' => 'Запонка с инициалами'],
                'description' => [
                    'en' => 'A silver cufflink engraved "A.R.", found on the study carpet.',
                    'ro' => 'Un buton de manșetă din argint, gravat cu „A.R.”, găsit pe covorul din birou.',
                    'ru' => 'Серебряная запонка с гравировкой «A.R.», найденная на ковре в кабинете.',
                ],
                'location' => self::STUDY,
                'points_to_suspect_id' => $suspects['andrei']->id,
                'is_red_herring' => true,
            ],
            [
                'type' => ClueType::Physical,
                'title' => ['en' => 'Glass with lipstick', 'ro' => 'Pahar cu urme de ruj', 'ru' => 'Бокал со следами помады'],
                'description' => [
                    'en' => 'A champagne glass on the desk with a trace of dark red lipstick.',
                    'ro' => 'Un pahar de șampanie pe birou, cu o urmă de ruj roșu-închis.',
                    'ru' => 'Бокал для шампанского на столе со следом тёмно-красной помады.',
                ],
                'location' => self::STUDY,
                'points_to_suspect_id' => $suspects['elena']->id,
                'is_red_herring' => true,
            ],
            [
                'type' => ClueType::Document,
                'title' => ['en' => 'Switchboard log', 'ro' => 'Registrul centralei telefonice', 'ru' => 'Журнал коммутатора'],
                'description' => [
                    'en' => 'The hotel operator\'s log: a call from the lobby booth to Cricova, from 23:02 to 23:05. No other calls until midnight.',
                    'ro' => 'Registrul telefonistei hotelului: un apel din cabina din hol către Cricova, de la 23:02 la 23:05. Niciun alt apel până la miezul nopții.',
                    'ru' => 'Журнал телефонистки отеля: звонок из будки в холле в Криково с 23:02 до 23:05. До полуночи других звонков не было.',
                ],
                'location' => ['en' => 'Hotel reception', 'ro' => 'Recepția hotelului', 'ru' => 'Стойка регистрации отеля'],
                'points_to_suspect_id' => $suspects['victor']->id,
            ],
            [
                'type' => ClueType::Document,
                'title' => ['en' => 'Ledger with a note', 'ro' => 'Registru contabil cu o notă', 'ru' => 'Бухгалтерская книга с пометкой'],
                'description' => [
                    'en' => 'The winery ledger. Several promissory notes bear Leon\'s signature, but the strokes are uneven. In the margin, in pencil: "V.M.?"',
                    'ro' => 'Registrul cramei. Mai multe cambii poartă semnătura lui Leon, dar trăsăturile sunt inegale. Pe margine, cu creionul: „V.M.?”',
                    'ru' => 'Бухгалтерская книга винодельни. На нескольких векселях стоит подпись Леона, но линии неровные. На полях карандашом: «V.M.?»',
                ],
                'location' => ['en' => 'Desk drawer in the study', 'ro' => 'Sertarul biroului', 'ru' => 'Ящик письменного стола в кабинете'],
                'points_to_suspect_id' => $suspects['victor']->id,
            ],
            [
                'type' => ClueType::Testimony,
                'title' => ['en' => 'A man on the service stairs', 'ro' => 'Un bărbat pe scara de serviciu', 'ru' => 'Мужчина на служебной лестнице'],
                'description' => [
                    'en' => 'Sofia Lungu admits she saw a man in a grey suit going up the service stairs at about 23:10.',
                    'ro' => 'Sofia Lungu recunoaște că a văzut un bărbat în costum gri urcând pe scara de serviciu în jurul orei 23:10.',
                    'ru' => 'София Лунгу признаётся, что около 23:10 видела мужчину в сером костюме, поднимавшегося по служебной лестнице.',
                ],
                'location' => self::SERVICE_STAIRS,
                'points_to_suspect_id' => $suspects['victor']->id,
            ],
        ]);
    }
}
