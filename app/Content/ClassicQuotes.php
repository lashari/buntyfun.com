<?php

namespace App\Content;

/**
 * Short lines from old, public domain books for the small quote topics: topic => [[author, line], ...].
 * Chosen and checked by us on 12-23-2026; where each line comes from is in QuoteSources::ALL.
 */
class ClassicQuotes
{
    public const ALL = [
        'knowledge' => [
            ['Thomas Jefferson', 'I cannot live without books.'],
            ['George Herbert', 'Woe be to him that reads but one book.'],
            ['Ralph Waldo Emerson', 'There is no knowledge that is not power.'],
            ['Sydney Smith', 'No furniture so charming as books.'],
            ['Charles Lamb', 'When I am not walking, I am reading; I cannot sit and think. Books think for me.'],
            ['Thomas Carlyle', 'The true University of these days is a Collection of Books.'],
            ['Thomas Paine', 'Where knowledge is a duty, ignorance is a crime.'],
            ['Samuel Johnson', 'Curiosity is one of the permanent and certain characteristics of a vigorous intellect.'],
            ['Francis Bacon', 'Reading maketh a full man; conference a ready man; and writing an exact man.'],
            ['William Hazlitt', 'Books let us into their souls and lay open to us the secrets of our own.'],
            ['William Wordsworth', 'Come forth into the light of things, let Nature be your teacher.'],
            ['Benjamin Disraeli', 'There is no education like adversity.'],
            ['Benjamin Disraeli', 'A University should be a place of light, of liberty, and of learning.'],
            ['Henry Wadsworth Longfellow', 'As turning the logs will make a dull fire burn, so change of studies a dull brain.'],
        ],
        'integrity' => [
            ['Marcus Aurelius', 'A man then must stand erect, not be kept erect by others.'],
            ['Publilius Syrus', 'Even when there is no law, there is conscience.'],
            ['Benjamin Disraeli', 'Time is precious, but truth is more precious than time.'],
            ['Harriet Beecher Stowe', 'The truth is the kindest thing we can give folks in the end.'],
            ['William Blake', 'A truth that\'s told with bad intent beats all the lies you can invent.'],
            ['Ralph Waldo Emerson', 'People seem not to see that their opinion of the world is also a confession of character.'],
            ['John Ruskin', 'He who has the truth at his heart need never fear the want of persuasion on his tongue.'],
            ['Thomas Jefferson', 'There is not a truth existing which I fear or would wish unknown to the whole world.'],
            ['Frederick Douglass', 'The life of the nation is secure only while the nation is honest, truthful, and virtuous.'],
            ['Robert Louis Stevenson', 'A good conscience is eight parts of courage.'],
            ['John Dryden', 'For truth has such a face and such a mien as to be loved needs only to be seen.'],
        ],
        'creativity' => [
            ['Ralph Waldo Emerson', 'Every artist was first an amateur.'],
            ['Ralph Waldo Emerson', 'Science does not know its debt to imagination.'],
            ['John Keats', 'The imagination may be compared to Adam\'s dream: he awoke and found it truth.'],
            ['Edith Wharton', 'True originality consists not in a new manner but in a new vision.'],
            ['John Ruskin', 'Fine art is that in which the hand, the head, and the heart of man go together.'],
            ['Percy Bysshe Shelley', 'Reason respects the differences, and imagination the similitudes of things.'],
            ['Edward Young', 'Born Originals, how comes it to pass that we die Copies?'],
            ['William Hazlitt', 'Genius, like humanity, rusts for want of use.'],
            ['Benjamin Disraeli', 'Patience is a necessary ingredient of genius.'],
            ['Joseph Joubert', 'Genius begins great works; labor alone finishes them.'],
            ['Joseph Joubert', 'He who has imagination without learning has wings and no feet.'],
            ['Walter Bagehot', 'One of the greatest pains to human nature is the pain of a new idea.'],
            ['Henry James', 'We work in the dark, we do what we can, we give what we have. Our doubt is our passion and our passion is our task.'],
        ],
        'kindness' => [
            ['Alexander Pope', 'To err is human, to forgive divine.'],
            ['William Blake', 'It is easier to forgive an Enemy than to forgive a Friend.'],
            ['Samuel Johnson', 'Gratitude is a fruit of great cultivation; you do not find it among gross people.'],
            ['Anne Brontë', 'No generous mind delights to oppress the weak, but rather to cherish and protect.'],
            ['Booker T. Washington', 'I think I have learned that the best way to lift one\'s self up is to help someone else.'],
            ['Thomas Carlyle', 'A loving heart is the beginning of all knowledge.'],
            ['George Eliot', 'What do we live for, if it is not to make life less difficult to each other?'],
            ['William Shakespeare', 'How far that little candle throws his beams! So shines a good deed in a naughty world.'],
            ['William Shakespeare', 'The quality of mercy is not strained. It droppeth as the gentle rain from heaven upon the place beneath.'],
            ['William Wordsworth', 'That best portion of a good man\'s life, his little, nameless, unremembered acts of kindness and of love.'],
            ['Marcus Aurelius', 'Men exist for the sake of one another. Teach them then or bear with them.'],
            ['Charles Dickens', 'No one is useless in this world who lightens the burden of it for any one else.'],
            ['Rabindranath Tagore', 'Men are cruel, but Man is kind.'],
        ],
    ];

    /** @return array<int, array<string, mixed>> rows for the quotes table */
    public static function rows(): array
    {
        $rows = [];
        foreach (self::ALL as $topic => $lines) {
            foreach ($lines as [$author, $body]) {
                $rows[] = ['body' => $body, 'author' => $author, 'author_slug' => \App\Models\Quote::slugForAuthor($author), 'topic' => $topic,
                    'tags' => $topic, 'hash' => \App\Models\Quote::hashFor($body), 'source' => 'classic', 'status' => 'published'];
            }
        }

        return $rows;
    }
}
