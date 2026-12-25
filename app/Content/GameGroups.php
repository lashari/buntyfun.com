<?php

namespace App\Content;

use App\Models\Game;
use Illuminate\Support\Collection;

/** Game group pages (/games/2-player ...), related games and short answers. Facts describe the games as built. */
class GameGroups
{
    public const ALL = [
        '2-player' => [
            'label' => '2 player games',
            'title' => '2 Player Games on One Phone — Free, No Download | BuntyFun',
            'description' => 'Free 2 player games for one phone or computer: carrom, ludo, chess, 12 beads, dots and boxes, connect four and more. No download or sign-up.',
            'h1' => '2 player games on one device',
            'intro' => [
                'These games let two people play on the same phone, tablet or computer. You pass the device or sit on opposite sides, so nobody needs an account and only one of you needs internet.',
                'For a quick round, pick tic-tac-toe or connect four. Dots and boxes and 12 beads need more thought. Carrom is about aim, ludo needs luck with the dice, and chess can fill an evening.',
            ],
            'notes' => [
                'tic-tac-toe' => 'Two players only, and the shortest game here.',
                'connect-four' => 'Choose "vs human" for a friend on the same device.',
                'dots-and-boxes' => 'Boards from 3x3 to 6x6 boxes. Pick "2 players" at the top.',
                '12-beads' => 'White and red take turns. Works well with the phone flat between you.',
                'carrom' => 'White shoots from the bottom of the board and black from the top.',
                'ludo' => 'Pass and play for 2, 3 or 4 people.',
                'chess' => 'Full rules, with a button to flip the board.',
                'classic-pool' => 'Eight-ball for two. Needs a mouse and keyboard.',
                'neon-street-run' => 'Split-screen racing for two on a computer.',
            ],
        ],
        'puzzle' => [
            'label' => 'Puzzle games',
            'title' => 'Free Puzzle Games Online — Arrow, Block, Sort and Logic | BuntyFun',
            'description' => 'Free online puzzle games: arrow escape, 8x8 block puzzle, nut sort, water sort, sudoku, 2048, minesweeper and more. Play in the browser.',
            'h1' => 'Free puzzle games',
            'intro' => [
                'Calm games with no download. Some take a minute, like one board of Arrow Escape. Others, like a hard sudoku, can take half an hour.',
                'If you like tidying things up, start with nut sort or water sort: every level in both can be solved. If you like planning space, try the 8x8 block puzzle. For pure logic, go to sudoku, 0h n0 or minesweeper.',
            ],
            'notes' => [
                'arrow-escape' => 'Order puzzle. Three hearts, no timer pressure.',
                'block-puzzle-8x8' => 'Space puzzle. Your game is saved if you close the page.',
                'nut-sort' => 'Sorting puzzle with signs on the colours, so you do not need to tell them apart by colour alone.',
                'water-sort' => 'Sorting puzzle with tubes instead of bolts.',
                'sudoku' => 'Number logic in three levels, always one solution.',
                '2048' => 'Merge puzzle. Swipe or use the arrow keys.',
                'minesweeper' => 'Work out where the mines are from the numbers.',
                '0h-n0' => 'A small logic grid with red and blue dots.',
                'sokoban' => 'Push boxes to their places without getting stuck.',
                'color-match' => 'Flood the board with one colour in 25 moves.',
                'mahjong-solitaire' => 'Match free tiles from a pile of 144.',
                'block-drop' => 'Falling blocks, for when you want some speed.',
            ],
        ],
        'daily' => [
            'label' => 'Daily games',
            'title' => 'Daily Games — One New Puzzle Every Day, Free | BuntyFun',
            'description' => 'Free daily games: an arrow puzzle, a hidden word, trivia and a riddle, new every day. Play in your browser with no account.',
            'h1' => 'Daily games',
            'intro' => [
                'Each of these gives everyone the same new puzzle every day, so you can compare results with friends and family.',
                'All of them together take a few minutes. Your results stay in your own browser, and there is nothing to sign up for.',
            ],
            'notes' => [
                'arrow-escape' => 'Press Daily at the top of the game. Share your time and hearts when you finish.',
                'daily-word' => 'Six tries to find a five-letter word.',
                'daily-trivia' => 'Five questions with explanations and a streak.',
                'daily-brain-challenge' => 'One riddle, with the answer explained.',
            ],
            'more' => ['rare-answer-game', 'urdu-word-game', 'complete-the-verse', 'sentence-scramble', 'urdu-sentence-game', 'finish-the-proverb', 'word-groups'],
        ],
    ];

    /** Games that belong next to each other but share no group. */
    private const NEAR = [
        'snake' => ['bubble-shooter', 'ball-and-wall', 'tower-builder', 'ant-flap', '2048', 'reaction-time'],
        'checkers' => ['12-beads', 'chess', 'reversi', 'dots-and-boxes', 'connect-four', 'ludo'],
        'reversi' => ['checkers', '12-beads', 'chess', 'connect-four', 'dots-and-boxes', 'carrom'],
        '12-beads' => ['checkers', 'carrom', 'ludo', 'chess', 'dots-and-boxes', 'reversi'],
        'carrom' => ['ludo', '12-beads', 'classic-pool', 'dots-and-boxes', 'snakes-and-ladders', 'connect-four'],
        'ludo' => ['snakes-and-ladders', 'carrom', '12-beads', 'dots-and-boxes', 'connect-four', 'chess'],
        'snakes-and-ladders' => ['ludo', 'carrom', 'dots-and-boxes', 'memory-match', 'connect-four', 'tic-tac-toe'],
        'nut-sort' => ['water-sort', 'arrow-escape', 'block-puzzle-8x8', 'color-match', '2048', 'mahjong-solitaire'],
        'water-sort' => ['nut-sort', 'arrow-escape', 'color-match', 'block-puzzle-8x8', '2048', 'sokoban'],
        'block-puzzle-8x8' => ['block-drop', '2048', 'arrow-escape', 'nut-sort', 'color-match', 'sudoku'],
        'arrow-escape' => ['block-puzzle-8x8', 'nut-sort', 'sokoban', 'daily-word', 'water-sort', '0h-n0'],
    ];

    private const QUESTIONS = [
        'ludo' => [
            'Can 2 players play ludo here?' => 'Yes. Choose 2 players and Pass & play, then hand the phone over after each turn. You can also play with 3 or 4 people, or against the computer.',
            'What happens after three 6s in a row?' => 'You lose that turn and the dice goes to the next player.',
            'Do I need the exact number to finish?' => 'Yes. A token only reaches the centre on the exact roll.',
        ],
        'snake' => [
            'Can the snake go through the walls?' => 'No. Hitting a wall ends the game, and so does biting your own body.',
            'How fast does it get?' => 'The snake speeds up after every five pieces of food, up to a top speed.',
            'Can I play snake on a phone?' => 'Yes. Swipe in the direction you want to turn.',
        ],
        'sudoku' => [
            'Does every sudoku here have one solution?' => 'Yes. Each puzzle is made in your browser and checked to have exactly one solution.',
            'What is different between easy, medium and hard?' => 'Harder levels start with more empty cells, so there are fewer numbers to work from.',
            'Do mistakes end the game?' => 'No. They are counted, and you can switch off Show mistakes if you want a stricter game.',
        ],
        'water-sort' => [
            'Can every water sort puzzle be solved?' => 'Yes. The game checks that each puzzle has a solution before it shows it to you.',
            'What can I do when I am stuck?' => 'Press Undo to take back moves, or Restart to begin the same puzzle again.',
            'How much does one tube hold?' => 'Four parts of colour. A tube is finished when all four are the same.',
        ],
        'chess' => [
            'Can two people play on one phone?' => 'Yes. Choose 2 Players and pass the phone. Flip board shows the game from the Black side.',
            'How strong is the computer?' => 'Easy often plays random moves. Medium looks two moves ahead and Hard looks three, so Hard suits casual players more than club players.',
            'Can I choose what a pawn becomes?' => 'No. A pawn that reaches the last row always becomes a queen here.',
        ],
        'tic-tac-toe' => [
            'Can I play against the computer?' => 'Not in this version. It is for two people sharing one screen.',
            'Who should win?' => 'Nobody, if both play well. Two careful players always draw.',
            'What is the best first move?' => 'The centre or a corner. The centre is on four winning lines, a corner on three and an edge on two.',
        ],
        '2048' => [
            'Can I go on after 2048?' => 'Yes. When you reach the 2048 tile you can keep going for a bigger one.',
            'Is my best score saved?' => 'Yes, in your own browser. Clearing the browser data removes it.',
            'Is 2048 luck or skill?' => 'Both. New tiles come in random places, but keeping the biggest tile in a corner makes a large difference.',
        ],
        'connect-four' => [
            'Who wins if both play perfectly?' => 'The player who goes first, by starting in the middle column. This was proved by computer in 1988.',
            'Can I play with a friend?' => 'Yes. Choose vs human to share one device.',
            'What if the board fills up?' => 'If nobody has four in a row, the game is a draw.',
        ],
        'arrow-escape' => [
            'Can every board be cleared?' => 'Yes. Boards are built so that there is always at least one arrow that can leave.',
            'Is the daily board the same for everyone?' => 'Yes, everyone gets the same board for the same date. It changes at midnight on your own device.',
            'Can I earn money with this arrow game?' => 'No. It is only for fun: there is nothing to buy and nothing is paid out.',
        ],
        'block-puzzle-8x8' => [
            'Do I need to download it?' => 'No. It runs in the browser on phones and computers.',
            'Can I turn the shapes?' => 'No. You place them as they come, which is what makes the planning interesting.',
            'How are points counted?' => 'One point for each square you place. Lines give 10, 40, 90 and so on for one, two or three lines with one shape, multiplied by your streak.',
        ],
        'nut-sort' => [
            'Is nut sort the same as water sort?' => 'The idea is the same: gather each colour in one place. Here nuts sit on bolts, and there is an extra bolt you can add once in each level.',
            'How many levels are there?' => 'There is no last level. They grow from 3 colours up to 10, and your level is saved in your browser.',
            'Is every level possible?' => 'Yes. Each level is solved by the game before you see it.',
        ],
        'carrom' => [
            'Can 2 players play carrom on one phone?' => 'Yes. Choose 2 players. White shoots from the bottom and black from the top, so you can sit on opposite sides.',
            'What is the queen worth?' => 'Three points, if you cover it and win. You also get one point for each coin the other player has left.',
            'Are these the official rules?' => 'They are home rules, kept simple: no toss, no boards and sets, and a foul costs one coin.',
        ],
        '12-beads' => [
            'What other names does 12 beads have?' => 'Bara Guti, 12 Guti and 12 Tehni are common names. It is closely related to the old game Alquerque.',
            'Is capturing compulsory?' => 'Not by default. Tick Must capture to play it that way.',
            'Can beads move backwards?' => 'Yes. Beads move and capture in every direction along the lines.',
        ],
        'dots-and-boxes' => [
            'Do I get another turn after closing a box?' => 'Yes, and it goes on for as long as you keep closing boxes.',
            'How do I beat the Hard computer?' => 'Count the long rows of boxes near the end. The player who does not have to open the first long row usually wins.',
            'Can it end in a draw?' => 'Only on boards with an even number of boxes, such as 4x4 or 6x6.',
        ],
    ];

    /** Published games of a group, in the order written above. */
    public static function games(string $group): Collection
    {
        $order = array_keys(self::ALL[$group]['notes']);

        return Game::where('status', 'published')->whereIn('slug', $order)->get()
            ->sortBy(fn (Game $g) => array_search($g->slug, $order, true))->values();
    }

    /** [group key => label] for the groups a game is in. */
    public static function of(string $slug): array
    {
        return array_map(fn ($g) => $g['label'], array_filter(self::ALL, fn ($g) => isset($g['notes'][$slug])));
    }

    public static function questions(string $slug): array
    {
        return self::QUESTIONS[$slug] ?? [];
    }

    /** Six related published games: hand-picked first, then same group, same genre, then others. Stable per game. */
    public static function related(Game $game, int $limit = 6): Collection
    {
        $near = self::NEAR[$game->slug] ?? [];
        $groups = array_keys(self::of($game->slug));
        $genre = GameGuides::for($game->slug)['genre'] ?? null;

        return Game::where('status', 'published')->whereKeyNot($game->id)->get()
            ->sortBy(function (Game $g) use ($near, $groups, $genre, $game) {
                $pos = array_search($g->slug, $near, true);
                $rank = match (true) {
                    $pos !== false => $pos,
                    (bool) array_intersect($groups, array_keys(self::of($g->slug))) => 20,
                    $genre && (GameGuides::for($g->slug)['genre'] ?? null) === $genre => 30,
                    default => 40,
                };

                // The hash spreads links over all games instead of always the first few by name.
                return sprintf('%02d-%s', $rank, md5($game->slug.$g->slug));
            })->take($limit)->values();
    }
}
