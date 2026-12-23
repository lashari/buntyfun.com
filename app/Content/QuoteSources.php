<?php

namespace App\Content;

use App\Models\Quote;

/**
 * Where a quote comes from, by Quote::hashFor(body): ['sourced' | 'wrong' | 'unsure', note].
 * Compared with Wikiquote on 12-23-2026. 'sourced' = an original book, letter or speech ("as quoted in" books are left out).
 */
class QuoteSources
{
    public const ALL = [
        '3ad9e398668abc72a376f3986350d7ccb06687b2' => ['sourced', 'Letter to Samuel Bowles (August 1858 or 1859)'], // 20 Emily Dickinson
        '177777323b0aede6d703c552d8c3e837736de252' => ['sourced', 'The Path Made Clear: Discovering Your Life\'s Direction and Purpose (2019)'], // 38 Oprah Winfrey
        'b8620ff21a129133897140ed95b5b7b8a245eb7e' => ['sourced', 'Niven\'s Laws'], // 46 Larry Niven
        'e975ba812aa49df818fe073a5e76e48f7fac000a' => ['unsure', 'The earliest print listed is a magazine from 1974.'], // 66 Søren Kierkegaard
        'c849e41c9af81fa1bf4f6e45d57b31671b5ee4bc' => ['wrong', 'It goes back to the Roman poet Propertius.'], // 79 Alexander Pope
        'e6f74f274ac6378ebfd046095b2ff8adfa0ddb6f' => ['sourced', 'Rita Hayworth and Shawshank Redemption, in Different Seasons (1982)'], // 87 Stephen King
        'd971268fa46609d809cc9a5f687e01182a3725cb' => ['wrong', 'A Disney designer, Tom Fitzgerald, wrote it for a theme park ride.'], // 106 Walt Disney
        '4d3f60d386072264589dc08ec21e42e2461e3d3b' => ['sourced', 'North of Boston (1914), A Servant to Servants'], // 109 Robert Frost
        'bf24cff5ab2f7a7b7acb1f17c12fe895cfc593eb' => ['sourced', 'Poor Richard\'s Almanack (1737)'], // 115 Benjamin Franklin
        'fa949fc3b7c8a45a01676cb9b603ad655b793fe7' => ['sourced', 'Song "Isle of Beauty"'], // 119 Thomas Haynes Bayly
        '5b581f92cfcda3d14a5e976dfa4aa63fe5703960' => ['sourced', 'The Bell (1958), ch. 19; 2001'], // 132 Iris Murdoch
        '176dd8c40183647865c72a5ae528f37b5e4c226e' => ['sourced', 'Rainbows End (2006)'], // 151 Vernor Vinge
        '366201c2ffe7527deeeb79cb80477bd58095c790' => ['sourced', '"Give!", 26 March 1944, in Tales from the Secret Annex'], // 164 Anne Frank
        '834f0799b047d93a5b44e44455c9697e185dfb88' => ['sourced', 'Intuitions and Summaries of Thought (1862), volume I'], // 180 Christian Bovee
        'df897d790a9a51265569341cbf7131abf063ad31' => ['sourced', 'The Moral Sayings of Publius Syrus, a Roman Slave, Maxim 528'], // 205 Publilius Syrus
        '2b786e2cb978daed51e4b71884771b3bd0ea0d53' => ['sourced', 'Jacula Prudentum (1651) (the wording there is a little different)'], // 236 George Herbert
        '070a2cbfdaebea0ace89bb064f898c3501923c6b' => ['sourced', 'Essay "Success"'], // 238 Ralph Waldo Emerson
        '1d67959d94af298f54929a5c50b537a9d1142302' => ['sourced', 'The Anatomy of Frustration (1936)'], // 253 H. G. Wells
        '824d98af3e7726753c3488da8bfb5577bda4d77b' => ['sourced', 'The Speed of Darkness (1968) (the wording there is a little different)'], // 263 Muriel Rukeyser
        '860b7b7aaece94053899e319a5f15be477f71c6a' => ['sourced', 'Illusions: The Adventures of a Reluctant Messiah (1977)'], // 270 Richard Bach
        '864ff16aaf7e9faa39bc7c23a77a637bb74facc0' => ['sourced', 'The Figure a Poem Makes (1939)'], // 272 Robert Frost
        '3045f2636a4eb4b11364f8bf6e8cd84c7c16d611' => ['sourced', 'Lauren Bacall By Myself and Then Some (2005) (the wording there is a little different)'], // 279 Lauren Bacall
        'b06f526152725c4fc4a3e3e8313e834a40c17ebc' => ['sourced', 'The Wolf and the Kid'], // 281 Aesop
        'c0f5e06c29b56146b1a1bdc192ca0ecce68e5154' => ['sourced', 'To My Daughters, With Love (1967)'], // 295 Pearl Buck
        'bfb8879f3719288127a65f88441432744f4d0a7e' => ['sourced', 'Narcissus and Goldmund (1930)'], // 298 Hermann Hesse
        '0200dc4ded2f9f6092e6568f227f52bf2dda8136' => ['sourced', '2008 Chairman\'s Letter'], // 303 Warren Buffett
        'aee8f4767596d111bc54bc8ad4956bef95b99249' => ['unsure', 'A 1959 article has it as an old sports saying.'], // 308 Babe Ruth
        '6b4830b1f2a1bdc10464570f691b9ff7b85bbe16' => ['wrong', 'Wikiquote lists it as a Mexican proverb.'], // 312 Laozi
        '56d296d0cd83d91a964d0a993e4a6e784f90343d' => ['sourced', 'Think and Grow Rich (1937) (the wording there is a little different)'], // 319 Napoleon Hill
        '4e2d868d1018c6cccd0d3e20982975ed91940b74' => ['sourced', 'West India Emancipation (1857)'], // 324 Frederick Douglass
        'f6da694efe039ba2c5746e49b1436e0828c58c5e' => ['sourced', 'Illusions: The Adventures of a Reluctant Messiah (1977)'], // 327 Richard Bach
        'd9daab196ce520b883ee395441a45e7e83d1ad7f' => ['sourced', 'The Wind and the Sun'], // 331 Aesop
        'c98aaf8fb5714ffc86a6ca31665e5989618a3c43' => ['sourced', 'Success! (1977)'], // 340 Michael Korda
        '021c56f6db941de7670b20c5024fc8af637b1ca5' => ['sourced', 'The Revolt of Islam (1817), Canto XI, st. 18 (the wording there is a little different)'], // 356 Percy Bysshe Shelley
        '5bcf80748b8a3ec265dfc26631492d4c60bdcdd7' => ['sourced', 'Political Aphorisms, Moral and Philosophical Thoughts (1848) (the wording there is a little different)'], // 358 Napoleon
        '0f21aa4c6b4733c8ad543eba08f88956f6f68bbd' => ['sourced', 'The Stakes of Diplomacy (1915), Ch. IV: "The Line of Least Resistance"'], // 377 Walter Lippmann
        '3e88582e67db49af3a736d37daf3235f6680c29a' => ['sourced', 'You Learn by Living (1960) (the wording there is a little different)'], // 379 Eleanor Roosevelt
        '4fca7ff473b49faabd42c16db66ed967859a7dfb' => ['sourced', 'The Moral Sayings of Publius Syrus, a Roman Slave, Maxim 865 (the wording there is a little different)'], // 415 Publilius Syrus
        'e27840d9f122ae00baf6a323dc4947ad7e11f799' => ['sourced', 'Outrageous Acts and Everyday Rebellions (1983)'], // 422 Gloria Steinem
        'f7a86d9e4c34d68da6e1438df8633c9e644975ad' => ['sourced', 'The Marriage of Heaven and Hell (1790–1793), Proverbs of Hell, Line 3'], // 432 William Blake
        'b8941ee4ea043aeab976f2f652595eeb663e4068' => ['sourced', 'Letter to Helen Keller, 1908'], // 439 William James
        'da099eaf2e3ac39750cef4bbe714be03ccc699b4' => ['unsure', 'It is also credited to Oscar Wilde and Les Brown.'], // 440 W. Clement Stone
        'ca0ca4afb64338c6fa8c93bac41712ca2ff5c016' => ['sourced', 'Article in The Rotarian, July 1940'], // 470 Babe Ruth
        '90bb8f9f76061d403c3b9e0cfb3bfb5d8c06d5a0' => ['sourced', '"How to Stay Young," Collier\'s Magazine (13 June 1953)'], // 475 Satchel Paige
        '232d49403536a3633be10037502aa6e5be9cbd6a' => ['sourced', 'The Notebooks of Leonardo da Vinci (1883)'], // 483 Leonardo da Vinci
        '5bbe4d98a0a8bee5394e66460f6c6d28f15956d0' => ['sourced', 'Letter to Nathaniel Macon (12 January 1819)'], // 484 Thomas Jefferson
        '1ac9fb85100e16ae5fa26af57bd0d477c5fd7805' => ['sourced', 'The Moral Sayings of Publius Syrus, maxim 1070'], // 485 Publilius Syrus
        'ae3dcbd7cc7cc97299d7dcc97c42d6f61a183193' => ['sourced', 'Don\'t Fall Off the Mountain (1970) (the wording there is a little different)'], // 508 Shirley MacLaine
        '30e62901482ee94d3b39490c9aa02a950fbfb232' => ['sourced', 'Essay "Prudence" (1841) (the wording there is a little different)'], // 515 Ralph Waldo Emerson
        '8aa2884b95265d0a01caadf127d4ee13b0552ada' => ['sourced', 'Middlemarch (1871-72)'], // 516 George Eliot
        '7bd58a136a9595a5b68d4a4e86bb1b8cc917b7da' => ['sourced', 'Faust, Part 1 (1808)'], // 518 Johann Wolfgang von Goethe
        '3b25cdc818933b79eda2c3aae8e1b5033c20ed08' => ['wrong', 'It is by the Polish writer Stanisław Jerzy Lec (1964).'], // 520 Voltaire
        '1c56587fe1a408f70a25c8d4a116a8572d3b5f57' => ['sourced', 'Stray Birds (1916), 75'], // 533 Rabindranath Tagore
        '9983d2b052147a14785ef1c0a4c872f47f9e9deb' => ['sourced', 'Letter to Fanny Bowditch, 22 October 1916'], // 534 Carl Jung
        '3542373fb052e9338f622582cf89d5177fa073c3' => ['sourced', 'The Notebooks of Leonardo da Vinci (1883) (the wording there is a little different)'], // 541 Leonardo da Vinci
        '265620859f53f19fe3c0c5ed96a3b65abc5c956f' => ['sourced', 'Speech at Stanford University, 2005'], // 549 Steve Jobs
        '9d974feed135b6a669489520231ee2233bfe79f3' => ['sourced', 'Death Comes for the Archbishop (1927), Book I, Ch. 4'], // 556 Willa Cather
        '834679fdf59b6029b0799f64f6ec625a95f84cf6' => ['sourced', '"My Day" newspaper column, 8 January 1936'], // 557 Eleanor Roosevelt
        '71d4faa0310adc1bf660d91fb42fcff0e0c004b6' => ['sourced', '"A Dream Within a Dream" (1849) (the wording there is a little different)'], // 559 Edgar Allan Poe
        'ad76a1ee8bdd274c7196e54e2a0f2e7a0b2a9eea' => ['sourced', 'Letter to Wilhelm Fliess, 15 October 1897'], // 561 Sigmund Freud
        'e3f482b6b9300a62354a8333e8638e4ac6fe0fb8' => ['sourced', 'The Marriage of Heaven and Hell (1790–1793), Proverbs of Hell, Line 15'], // 575 William Blake
        '54d663ca908ff04a0ad43e97d7a123ca2f33b372' => ['sourced', 'The Moral Sayings of Publius Syrus, a Roman Slave, Maxim 185'], // 588 Publilius Syrus
        '5feb105901ae56b7a0eb56aa88bd16295e4d736b' => ['unsure', 'It is also shared as an anonymous saying.'], // 597 Dr. Seuss
        '92efa9c44457ab0a04ad86f3e0cc0b3ae5d8c20b' => ['sourced', 'The Notebooks of Leonardo da Vinci (1883) (the wording there is a little different)'], // 601 Leonardo da Vinci
        '5e0be46bf00dfbeb5548ad0a23b266a8d673405e' => ['unsure', 'The only sources listed are modern books of quotations.'], // 604 Napoleon
        '363ce0198897ac2ee20860ee7118c40850516dbd' => ['unsure', 'People often name her 1937 book, but it is not there.'], // 606 Eleanor Roosevelt
        '7dca8eaee72b55794aafcb3375dd6fe06ef26a8a' => ['sourced', 'Sir Walter Scott (1838)'], // 609 Thomas Carlyle
        '73ce5c82c29350b94c54244206c78198e8f0f4da' => ['sourced', 'The Bridge Across Forever (1984)'], // 610 Richard Bach
        '51632b9741f133cad47a2e930d319c958c7e58f7' => ['sourced', 'State of the Union address, 1962'], // 612 John F. Kennedy
        '978227daaaac94571c70f597ae0a479402002aa5' => ['sourced', 'Address at the Prize Day Exercises at Groton School (1904) (the wording there is a little different)'], // 632 Theodore Roosevelt
        '5023a3ce7c2659577855d8ccf31ab44e7e747396' => ['unsure', 'It has carried his name only since the 1990s.'], // 636 Seneca the Younger
        '88ebf141fb354ec7b47c58915ebbe0d177ee4a27' => ['wrong', 'Harris Weinstock said something very close in 1914.'], // 638 Henry Ford
        '41295e2430964c95116a993efb5dd96910685ae4' => ['sourced', 'The Lion and the Mouse'], // 639 Aesop
        '3e2603c19db530ff72f33e1e01e3c1407377a762' => ['sourced', 'Grandma Moses: My Life\'s History (1951)'], // 661 Grandma Moses
        '47ccf0afd1a0d56b6ed4120e12a64050ef78e024' => ['sourced', 'Hard Times (1854), Bk. III, Ch. 1'], // 673 Charles Dickens
        '938b4cbd7178b05f7264db653bd639c6b3ab8b3a' => ['sourced', 'Illusions: The Adventures of a Reluctant Messiah (1977)'], // 681 Richard Bach
        'bf34039998fddf55d47e6d2375d82ea39317ea9d' => ['sourced', '"Youth and Age", st. 2 (1823–1832) (the wording there is a little different)'], // 690 Samuel Taylor Coleridge
        '725d2581c1c67492c4190bffc6eb94341c50639c' => ['unsure', 'The earliest print listed is from 1965, after he died.'], // 713 Henry Ford
        '906e9608660a659d290fec8c58cf42006d61c20e' => ['sourced', 'Tao Te Ching, chapter 46'], // 719 Laozi
        '30d467202041fe7e89f3c442acc0af560bddce32' => ['sourced', 'Tao Te Ching, chapter 56'], // 720 Laozi
        '78b1da1e5f7e1f93b18d90cb32b5a7491e9849f0' => ['sourced', 'Juno and the Peacock'], // 735 Aesop
        '1f0fbb46ff4a107a52a6d95a381f538dc15a297b' => ['sourced', 'The Writing Life (1989)'], // 738 Annie Dillard
        'd69bf27f77305d62d6be86e8a797dbbd30d03486' => ['sourced', 'The Lion, The Ass, and the Fox Hunting'], // 765 Aesop
        'bec5eb763f9a137e5aa2a354ec3de2fc699c9d8d' => ['sourced', 'The Dog and the Shadow'], // 766 Aesop
        '858a728fb2014a18daf2e581545b72210fdb7813' => ['unsure', 'The only source listed is a 2006 book.'], // 776 Amelia Earhart
        'cb255df2585c2dd05095a8b36fdb76666e78b810' => ['sourced', 'The Waves (1931), Bernard, section IX'], // 780 Virginia Woolf
        '0ad055d234ffb116557989c2e20c9310ce4d1555' => ['sourced', 'May-Day and Other Pieces (1867), Ode, st. 5 (the wording there is a little different)'], // 793 Ralph Waldo Emerson
        'ea67d535546901e434e6e3e58ca82c7fd6cdee82' => ['sourced', 'The Notebooks of Joseph Joubert (1883)'], // 794 Joseph Joubert
        'cc701e2ceef31232c8c70a6f4170525c4ccd1435' => ['sourced', 'Ambassador\'s Journal (1969) (the wording there is a little different)'], // 801 John Kenneth Galbraith
        'd2ba0cc54027aaea549336f19c9fd0b769cffc6f' => ['wrong', 'In 1919 LIFE magazine already printed it as an old saying.'], // 807 Franklin D. Roosevelt
        'dcc982cc1eaa31af6a30efc0055ac392ef720776' => ['unsure', 'The earliest print listed is from 1967, long after he died.'], // 821 Thomas Edison
        'dccf7b79c654957ce0e6005d4e45e3f592f6f79a' => ['sourced', '"Mormon Lilies", San Francisco Daily Evening Bulletin (1877)'], // 825 John Muir
        'b77b84a5f9ecf2c54a585401c8e4dc7eabf5524a' => ['sourced', 'Think and Grow Rich (1937)'], // 855 Napoleon Hill
        '82b4143312890a369b416b9a6669b2ef004e5b66' => ['sourced', 'Song "Instant Karma!" (1970)'], // 865 John Lennon
        '18d70ba0f58d0573c5f8339bb1e8274202f00f3e' => ['sourced', 'Long Walk to Freedom (1995)'], // 867 Nelson Mandela
        'ce7f7da004cb52d1fe39022a8a41bb647c0f04a7' => ['sourced', 'A Happy Death (written 1936–38)'], // 868 Albert Camus
        'fd952f23715d71ee982d47d638b8483c332a73c9' => ['sourced', 'Meditations, Book XII, 17'], // 875 Marcus Aurelius
        '3d8f85b88c877def7a3ab780e3cb26276e8bb105' => ['sourced', 'Marmion (1808), Canto VI, st. 17 (the wording there is a little different)'], // 880 Walter Scott
        '7a9c257fd9b2be3db93a14387962533a25390dda' => ['sourced', 'Conversations with Maya Angelou (1989)'], // 893 Maya Angelou
        '53823a578942ee973e847dbfd82e4b771613ae4f' => ['sourced', 'Sand and Foam (1926)'], // 900 Kahlil Gibran
        'd96f3cf56fac4943f985e6b04b4fcc98526ba84e' => ['sourced', 'Le Coq et l’Arlequin (1918)'], // 914 Jean Cocteau
        '4312c277982ddce363d5f0804ea57419144f6c33' => ['sourced', 'Contingencies of Reinforcement: A Theoretical Analysis (1969) (the wording there is a little different)'], // 916 B. F. Skinner
        '2457e7ba7b386bc081c0b04bb86ab5601a38a4f4' => ['sourced', 'Thus Spoke Zarathustra (1883), Part I, Chapter 4'], // 919 Friedrich Nietzsche
        '6d1c3fe938471e7523d232fdb2d41de7e5589257' => ['sourced', 'Tao of Jeet Kune Do (1975)'], // 923 Bruce Lee
        'ffc958088424940c4b074e97f3cbb3b2d30bf614' => ['sourced', 'The Story of Philosophy (1926), Introduction: On the Uses of Philosophy'], // 949 Will Durant
        'a659eac2c7224641948d0f4a854ef97ec3625e9d' => ['sourced', 'Speech at Rice University, 1962 (the wording there is a little different)'], // 954 John F. Kennedy
        '9db76b830d47af50d454c2f50a69d14348d7a04e' => ['sourced', 'Meditations, Book X'], // 959 Marcus Aurelius
        'b4e18ea3f0a68958fd0b70c99b88bcf3c291a43f' => ['sourced', 'Speech at Stanford University, 2005'], // 965 Steve Jobs
        '2b9ebf84b425c8fb8f250d454e1a686b220e5e2e' => ['sourced', 'One (1988)'], // 973 Richard Bach
        'ba9e087fa97a004e9d3bc563f90d9cb48f01a7d4' => ['wrong', 'It has not been found in his books, and it was in print in 1948 without a clear source.'], // 978 Søren Kierkegaard
        '130ab0a6fb9b4171b3f5c99bc8ae3d89f6d47cbb' => ['sourced', 'Loving Your Enemies (Christmas 1957) (the wording there is a little different)'], // 980 Martin Luther King Jr.
        '0fbbb6607fd7db1bb8a959f7fe20075763366ea2' => ['wrong', 'It is from an 1871 speech by his father, Dr Oliver Wendell Holmes Sr.'], // 997 Oliver Wendell Holmes Jr.
        '4d18fc710170f3a5a4b0bc327994d44a1f3d53a5' => ['sourced', 'Stray Birds (1916)'], // 1004 Rabindranath Tagore
        '2001d7c1e6083e83caa273c1150a81e7f99d6e55' => ['sourced', 'Letter CI: On the Futility of Planning Ahead'], // 1007 Seneca the Younger
        '5eff941be220c6895a8c5276f81ac0a83aadff1c' => ['wrong', 'This exact line is not in his writing. He wrote a longer sentence about good corn, chairs and knives.'], // 1009 Ralph Waldo Emerson
        'efc42fa378a32d68a63a44f139b58c8c532aa462' => ['unsure', 'The only source listed is a 1995 book.'], // 1017 Marcus Aurelius
        '28aaffeb7cc9c02723becb8ae0c82b94ceb255e9' => ['sourced', 'The Search for Signs of Intelligent Life in the Universe (1985), a play by Jane Wagner (the wording there is a little different)'], // 1019 Lily Tomlin
        'bb1f21720cd2a1ac0ca2577f2143f0463db136a3' => ['wrong', 'It was first found in the 1940s, with no author.'], // 1030 Henry David Thoreau
        '3525e23f1fd0f26009718fe7aac70506ab0a85a3' => ['sourced', '"My Day" newspaper column'], // 1055 Eleanor Roosevelt
        'f3b58b4f97d82a7a57db545fdef1e63acf829b54' => ['wrong', 'There is no sign that he said it. The idea is close to a passage in the old Chinese book Xunzi.'], // 1059 Benjamin Franklin
        'cb9b1ecc4f2acf57b2093db8f6ddc276af4ce2f2' => ['unsure', 'Nobody has found it in her writing.'], // 1061 Eleanor Roosevelt
        '1a06b9ab54f6860a9b57573c18938175f3e82d73' => ['sourced', 'Worstward Ho (1983)'], // 1075 Samuel Beckett
        '3bbded3aa286d1c44baa106fb6ee56e921164e57' => ['sourced', 'The Counsels of the Holy Father St. Francis, Admonition 27'], // 1105 Francis of Assisi
        '6f3e604e61efac44356e2d4ce3227d83af0d86ee' => ['unsure', 'A 1979 book has it as "Meade\'s Maxim", with no link to her.'], // 1107 Margaret Mead
        '28a513743021c14c456f46b25edf545871577bef' => ['sourced', 'The Old Man and the Sea (1952)'], // 1109 Ernest Hemingway
        'd007ec019023fa60f452f41eacabbe3cf5c28c45' => ['sourced', 'Striking Thoughts (2000)'], // 1118 Bruce Lee
        'b20d0e2b2679c7fd4758c9e34e2b9fb0624d8794' => ['sourced', 'Emma (1815) (the wording there is a little different)'], // 1144 Jane Austen
        'b6d0132e2b6f4fd9be73fa5a20956fe5220747bb' => ['sourced', 'Where the Blue Begins (1922)'], // 1161 Christopher Morley
        'ca43901cef4a14d9b597b7b00c15387926516419' => ['sourced', 'Letter, written in collaboration with John Gay, to William Fortescue (23 September 1725)'], // 1206 Alexander Pope
        'f1a529c85041c620d25d1dfdd36992f38f0895ca' => ['sourced', 'The Feminine Mystique (1963), Ch. 14 "A New Life Plan for Women"'], // 1213 Betty Friedan
        'fbd1bad569f7aa85631648db8368d7bd8401d86f' => ['sourced', 'Guesses at Truth (1827)'], // 1237 Julius Charles Hare
        'd4ad32bc36554cb0c4d46ba573deb6875489a29a' => ['sourced', 'Speech at the launch of Mindset Network, 16 July 2003 (the wording there is a little different)'], // 1239 Nelson Mandela
        '78285299758594fcf25135d6045f4fa901cebfdd' => ['sourced', 'Society and Solitude (1870), Works and Days'], // 1240 Ralph Waldo Emerson
        'd933c0b21b79040054736881e34fd714166c1a19' => ['sourced', 'Striking Thoughts (2000)'], // 1246 Bruce Lee
        '6e6d387cbff9af7dc8dc29925613ec907421a196' => ['sourced', 'Modern Man in Search of a Soul (1933)'], // 1248 Carl Jung
        '73cf4d5bcfa79d2fe95d745ba968dd1666a30805' => ['sourced', 'Report to Greco (1965) (the wording there is a little different)'], // 1269 Nikos Kazantzakis
        '941d61922fbe0f0959d935d4d0dc31a2336b5d28' => ['wrong', 'It has not been found in his work, or in Helen Keller\'s. It is listed as a proverb.'], // 1278 Walt Whitman
        'a7fac00e24e13606b5e31b277405c190ab579da4' => ['sourced', 'An Evening (Wasted) With Tom Lehrer (1959), Introduction to "We Will All Go Together When We Go"'], // 1280 Tom Lehrer
        '7af0dd9425b35ac9ce2b6ca59db41fcf706f9a5c' => ['sourced', 'Contarini Fleming (1832)'], // 1282 Benjamin Disraeli
        '9d9e8949c24f064e2610698eb84b48616b02fbc0' => ['sourced', 'Zen and the Art of Motorcycle Maintenance (1974), Ch. 20'], // 1289 Robert M. Pirsig
        'd4b27338ed876b198d586b2353487eae23994590' => ['sourced', 'Zen and the Art of Motorcycle Maintenance (1974), Ch. 25'], // 1315 Robert M. Pirsig
        '4d681f107786d9441f48f680f332562991d27c61' => ['sourced', 'The Marriage of Heaven and Hell (1790–1793), Proverbs of Hell, Line 41'], // 1318 William Blake
        '007fdade0f67e83eb1f87b241a7a29b2f63d021b' => ['sourced', 'Speech at Kansas State University, 18 March 1968'], // 1320 Robert F. Kennedy
        '7004ed247ad8f06e76283168b9748ce10ea98a5d' => ['sourced', 'Illusions: The Adventures of a Reluctant Messiah (1977)'], // 1322 Richard Bach
        'c42f69e4937d7bb0edfe801f21b1b7486d4df2f8' => ['sourced', 'Manhattan Murder Mystery (1993)'], // 1334 Woody Allen
        'e9abf727cb7430ba49b1e8986065cca3c73f0141' => ['sourced', 'In Search of Our Mothers\' Gardens: Womanist Prose (1983)'], // 1338 Alice Walker
        'c80dc1aa6274fae3ed8df953799be5dd1222424e' => ['sourced', 'What I Believe (1938)'], // 1339 E. M. Forster
        '563e90e727dd7852ed1db8396e3fc96409e8b274' => ['sourced', 'The Salmon of Doubt (2002)'], // 1346 Douglas Adams
        '8d7e10e8f01f0bd052958c170c3c6ff2aadb5120' => ['sourced', 'Lothair (1870)'], // 1351 Benjamin Disraeli
        '7e4ecd5eb6d863ba4cac2d419c64df5544757e2f' => ['wrong', 'It is from the play "Torquato Tasso" by Goethe.'], // 1373 Torquato Tasso
        '20b2e0a5d64eeda5ae9b97623565b778d38e608f' => ['wrong', 'It is by the painter Sir Joshua Reynolds. Edison liked it and put it on the wall.'], // 1377 Thomas Edison
        '6068b30e04f0c37e488e014761c5f9dbea9f173b' => ['sourced', 'The Quest for Certainty (1929), Ch. XI (the wording there is a little different)'], // 1381 John Dewey
        'ff52962aa0071560104894681a55ccbde659aec9' => ['wrong', 'Vincent van Gogh wrote almost the same in a letter in 1885.'], // 1387 Pablo Picasso
        'c9efc4d3200236d64c08075ec0fb5372d1f83400' => ['sourced', 'An Essay Concerning Human Understanding (1689), Book 1, Ch. 3, sec. 3'], // 1388 John Locke
        '2bd73befcb9e0002817b126fac03fb6ce6a15fd1' => ['wrong', 'It has not been found in his papers.'], // 1389 Thomas Jefferson
        '710cfb8588059ae97317f22068e526406efab686' => ['wrong', 'The prayer is not in the collected writings of St Francis.'], // 1396 Francis of Assisi
        '6a341553e204f602d7eafe747d5ea8dfe8be15c0' => ['sourced', 'The Philosophy of Andy Warhol (1975), Ch. 7: Time'], // 1404 Andy Warhol
        '77923dac03cb93fe8dd746c4e4fa56a596c2557e' => ['unsure', 'TIME magazine gave it his name in 1976, after he died.'], // 1410 Pablo Picasso
        '300e995abffca596e762b9d99673a85c612efc93' => ['sourced', 'Parerga and Paralipomena (1851), Studies in Pessimism, "Psychological Observations"'], // 1413 Arthur Schopenhauer
        '895df04e797cf8874c63b26c7520dcebfcd9e857' => ['sourced', 'The Needs of the Soul (1949), Ch. 3, Liberty'], // 1418 Simone Weil
        'ba5134e426df757b896aef4e659abc9c89bf88f0' => ['sourced', 'War and Laughter (1916), "The Wise"'], // 1425 James Oppenheim
        'a34de3ba397c24188fc75599ddae667d03728f6b' => ['sourced', 'The Marriage of Heaven and Hell (1790–1793), Proverbs of Hell, Line 12'], // 1426 William Blake
        'f25e7711d4f4823b29f1aa0895799d540bbfc4aa' => ['sourced', 'Margaret Ogilvy (1897), Ch. 8'], // 1434 J. M. Barrie
        'bd5fabb8d661002519f9db052de95cd8447fe48f' => ['wrong', 'It is by Marianne Williamson. He did not say it in his 1994 speech.'], // 1437 Nelson Mandela
        'f8aefaba1ac114fb0891f7642e180704c12a6551' => ['sourced', 'Self-Consciousness: Memoirs (1989), Ch. 3'], // 1456 John Updike
        'c907b08f1580e0c97e560581861ea6fe889a4268' => ['sourced', 'Markings, notes from 1925–1930'], // 1458 Dag Hammarskjöld
        '386d9e9e8382ca9bcf34857bdfe3069b18fac1da' => ['unsure', 'It was an anonymous saying before it got her name.'], // 1460 Eleanor Roosevelt
        '7593dde60c53f5f2c2f02b7436733ef589cf7221' => ['sourced', 'Quiet Strength (2000)'], // 1464 Rosa Parks
        '0388d5a1ae38082440576257bc33391da8dcad1b' => ['sourced', 'The Clowns of God (1981), Ch. II (ellipses in original)'], // 1467 Morris West
        '9483458e473b96510be2e8b1dda97d4f08d479a7' => ['sourced', 'Homo Faber (1957)'], // 1472 Max Frisch
        '27c8d520cb5e915113ff56c5e04480f7f82badb6' => ['sourced', 'New Thought Pastels (1913), Love'], // 1478 Ella Wheeler Wilcox
        '84dc81ef93708048d84aa8bfd8d99ba73de49284' => ['sourced', '60 Minutes interview, 18 March 2012'], // 1494 Elon Musk
        'e514aeb62cb80f51c55ffa12764478018e91e9b8' => ['sourced', 'A Preface to Morals (1929), Ch. XV: "The Moralist in an Unbelieving World", §2'], // 1503 Walter Lippmann
        'ce4364c2b154c24c10a3df1bee30b71a47fe1352' => ['sourced', 'The Ayn Rand Letter (1971–1976)'], // 1521 Ayn Rand
        'ffbfec11eefd444d543b010958f77914621436ea' => ['sourced', 'Memories, Dreams, Reflections (1963)'], // 1526 Carl Jung
        'ea75e076b21b1dafbf2ab0a3da9d385614b05a8c' => ['sourced', 'The Book on the Taboo Against Knowing Who You Are (1966)'], // 1534 Alan Watts
        '702eab21a4147374052c0fca4174b801a83bfc3c' => ['sourced', '"Vesalius in Zante" (1902) (the wording there is a little different)'], // 1540 Edith Wharton
        '530d1990d8aadeeefa306628292e24972a8428e1' => ['wrong', 'It has not been found in his writing. Sydney Smith wrote a very similar line.'], // 1564 Edmund Burke
        '3558246fa87da8c0607f6084a37f4f9b235f3c81' => ['sourced', 'Process and Reality (1929)'], // 1567 Alfred North Whitehead
        '1a1a3e6af40d57c7be1d2daffb8598e26bd3f586' => ['sourced', 'The Motto Book (1907)'], // 1587 Elbert Hubbard
        '8ecaad3c0bda42793b23191090873942c68ab779' => ['sourced', 'Salutation of the Virtues'], // 1590 Francis of Assisi
        '1095f8db23d3fa41eeaec4a90e868fe887f59e81' => ['sourced', 'The Note Book of Elbert Hubbard (1927)'], // 1594 Elbert Hubbard
        '068ce68be65569bb3987b53edb5df33d2e87f5e4' => ['wrong', 'This is a shorter version of what he wrote in My First Summer in the Sierra (1911).'], // 1596 John Muir
        '894a353cf0e6295073862d1e7d72309b06ead468' => ['unsure', 'The only source listed is a 1999 book.'], // 1600 Galileo Galilei
        '754bb60cff8d5b94219d8d9ac62baab3e38ba244' => ['sourced', 'Note-Book of Anton Chekhov (1921)'], // 1610 Anton Chekhov
        '82aa16b82543155ffef01876168a4aa1273a0bda' => ['sourced', 'Little Brother (2008)'], // 1614 Cory Doctorow
        'a3bb116566364d46913f04fb56c314ff23d4637f' => ['sourced', 'Familiar Studies of Men and Books (1882)'], // 1615 Robert Louis Stevenson
        '975acba8c29eaf17c11d1b1a08194f57c2cfea4b' => ['sourced', 'Michael Angelo, a play printed after his death'], // 1623 Henry Wadsworth Longfellow
        '2edfde156a9cc405d7ddee0648522b7b90aff7bc' => ['sourced', 'Ends and Means (1937), ch. 1'], // 1654 Aldous Huxley
        '7d2c8c465187912e486377dfa892a7f4a638ce31' => ['wrong', 'These English lines are not a real translation of Goethe.'], // 1662 Johann Wolfgang von Goethe
        '2ff4e9b73fdd6204cf7559a4f0c984d8e9183fc0' => ['wrong', 'It is in no known translation of the Meditations.'], // 1667 Marcus Aurelius
        '2781971672a4831575cf4ac45705433c65ce0c40' => ['sourced', 'A Preface to Morals (1929), Ch. XII: "The Business of the Great Society", §9'], // 1674 Walter Lippmann
        'bee34f178a1d33d9f5fc83bcb482ea61a1c5ed4e' => ['sourced', 'Terre des Hommes (Wind, Sand and Stars), 1939'], // 1678 Antoine de Saint-Exupéry
        '32e3a6cbd6d0b6211c79d92ce0f2fe5aaaf4f2c4' => ['wrong', 'It was printed in 1940 in a book by Henry Stanley Haskins.'], // 1682 Ralph Waldo Emerson
        'f567aa0387bf473061a740c7bafbacf0efc4f570' => ['sourced', 'The Illustrated Woody Allen Reader (1993)'], // 1688 Woody Allen
        '89dc361e6627137450b6af68d6968888c74a0981' => ['sourced', 'Society and Solitude (1870), Success (the wording there is a little different)'], // 1703 Ralph Waldo Emerson
        'bd05ab179a0e6f669e0aadd5a09a11cb6e47cbc3' => ['unsure', 'It is also credited to Dawson Trotman.'], // 1710 Amelia Earhart
        '457cb0028812c101752800329efd771a7547f1a0' => ['sourced', '"Eleonora" (1841)'], // 1718 Edgar Allan Poe
        'e70fc47a6f1e8dac7cf31d79823a0e5a47e4e3e5' => ['sourced', 'Meditations of a Parish Priest (1866), Part 1, LXXIV'], // 1726 Joseph Roux
        'e6c03f380a7814c9bab11366c7ff75f0fac7f0df' => ['wrong', 'It is by Marianne Williamson. He did not say it in his 1994 speech.'], // 1727 Nelson Mandela
        'fad21dd176af6386db26f3bbb0dcabcd51128278' => ['sourced', '"Self-Culture", an address in Boston (September 1838)'], // 1731 William Ellery Channing
        '58614cc56c8c03bf66f116e0bf463954eb4162e8' => ['wrong', 'It is not in the Meditations.'], // 1734 Marcus Aurelius
        'b279121b6b75a8868ecf44b781bd81afe98dbcfc' => ['sourced', 'Modern Man in Search of a Soul (1933)'], // 1741 Carl Jung
        'c9592820d042c59e6c2ae2ad236d43c3fae777f1' => ['sourced', 'The Woman of Andros (1930), based on Terence\'s Andria'], // 1748 Thornton Wilder
        'e52ee9045dda867ff9ee2d7ed7cab72096c05784' => ['sourced', 'Illusions: The Adventures of a Reluctant Messiah (1977)'], // 1755 Richard Bach
        'b8891f95440b69a5274b4b0226b53f6d2e03999b' => ['sourced', 'Optimism (1903) (the wording there is a little different)'], // 1758 Helen Keller
        'dbe905baf315a64a19f2194235027d50aee10863' => ['sourced', '"The Storyteller" (1936)'], // 1760 Walter Benjamin
        '1c2ee33715bccf047c619442658a87eb30097671' => ['sourced', 'Modern Man in Search of a Soul (1933)'], // 1777 Carl Jung
        '98b9ea578a092aa63792c9b0999264e35ba08df9' => ['sourced', 'Time Must Have a Stop (1944), Ch. 7 (the wording there is a little different)'], // 1796 Aldous Huxley
        '61c1a7303fb5fa333ed167200d0209bcb720dd97' => ['sourced', 'The Tenant of Wildfell Hall (1848), Ch. XXIII: First weeks of Matrimony; Helen to Arthur'], // 1802 Anne Brontë
        '4f3556a8925879a1f322895bfb5f8fc7f1a79044' => ['wrong', 'Nobody knows who said it first.'], // 1805 Laozi
        '4fc01adb38bf4c8004ab8f31441f3eef74979a90' => ['sourced', 'The Golden Book Magazine (July 1935), "Clues" (the wording there is a little different)'], // 1819 William Lyon Phelps
        '701f05caeded885bb3c2caa3a555de31bc3721b6' => ['sourced', 'A New Earth (2005)'], // 1825 Eckhart Tolle
        'e8b646c76b864f64cbcea38f33693241c14bd909' => ['sourced', 'Budo (1938)'], // 1840 Morihei Ueshiba
        '06aa8616fa5253b6c6b5fc6fbde2c8abf0e52a60' => ['sourced', 'What America Means to Me (1943), Ch. 10'], // 1844 Pearl Buck
        '179069522d954f1e9e3e59cb80180ee8a07963de' => ['wrong', 'It is linked to him only on social media.'], // 1860 Dr. Seuss
        '64a549fb47cc5b129b03ac036ec203d5313e909b' => ['sourced', 'Illusions: The Adventures of a Reluctant Messiah (1977)'], // 1863 Richard Bach
        '88bcb90a9726161ce1da525c1b585a22e65c0225' => ['sourced', 'A Thousand & One Epigrams: Selected from the Writings of Elbert Hubbard (1911)'], // 1875 Elbert Hubbard
        'a3576fb921fce0ec4b98c97415f669bf0156917f' => ['wrong', 'It is a translation of an older French saying, printed in 1809.'], // 1878 Alfred Tennyson
        '271fe77d3ae6b30dd8f249203545a5af64088f82' => ['sourced', 'Progress of Culture Phi Beta Kappa Address (July 18, 1867)'], // 1890 Ralph Waldo Emerson
        'f1fbbfc0649cbda4fe62f6ba8d4a29d8692a5932' => ['sourced', 'The Doctor\'s Dilemma (1911), Preface'], // 1905 George Bernard Shaw
        '0930e74070881f8b80bb3f0aaca4fa9cc945f80b' => ['unsure', 'The only source listed is a 2003 book.'], // 1933 J. Paul Getty
        'a9fc8daee1ee3b6083f66e2e4b980ba7eacd0578' => ['sourced', 'Mountain Interval (1916, 1920), The Road Not Taken, st. 4'], // 1942 Robert Frost
        '077ef9d3d9c36d38fe88b459c474e0ae439dba1d' => ['sourced', 'The Greatest Salesman in the World (1968), Ch. 9: The Scroll Marked II (the wording there is a little different)'], // 1966 Og Mandino
        'ad1b5f9ddd60d677a12fcc730a52674da42c3d4e' => ['sourced', 'Essays, Book II, chapter 16'], // 1988 Michel de Montaigne
        '5090e9c4890ea8e327a9f9887cbfff8a1522c358' => ['sourced', 'Letter to Thomas Leiper (12 June 1815)'], // 2015 Thomas Jefferson
        '7342f807d29353100ff98079b14bda659906c93d' => ['sourced', 'A Short History of England (1917)'], // 2016 G. K. Chesterton
        '70d73bcdd4cdf115117308a83a93ae2c7919a534' => ['sourced', 'The Power of Now (1997)'], // 2022 Eckhart Tolle
        'f760a5971ba3dcae4d94f4d53ec68fc7bd77455e' => ['sourced', 'The Joy of Children (1966)'], // 2023 Pearl Buck
        'fdae4c811e998d24906b886587927d659ab66344' => ['sourced', 'Letter to Bushrod Washington (15 January 1783)'], // 2026 George Washington
        '6015d15430daff6857a6cecabd3835b3671cfc26' => ['sourced', 'La Fin de Chéri (The Last of Cheri) (1926) (tr. Roger Senhouse)'], // 2028 Colette
        '2e52c97cfdfb3e17760aabd591e0abe945c2928c' => ['wrong', 'Nobody knows where or when it started.'], // 2031 Laozi
        'ee4a553edd674600f68deda6b978d6bb2ee79875' => ['sourced', 'Soliloquies in England and Later Soliloquies (1922), "Friendships"'], // 2044 George Santayana
        '9a5e0100dd9c13ea98c48516013c2fbc4af64e0c' => ['sourced', 'The Notebooks of Leonardo da Vinci (1883) (the wording there is a little different)'], // 2049 Leonardo da Vinci
        '23f1f8d60657a07aac3a13bb9c4b3bc0b67f4393' => ['sourced', 'Up From Slavery (1901), Chapter XI: Making Their Beds Before They Could Lie On Them'], // 2060 Booker T. Washington
        'eca6a5d6c3902d22b8735e9df7e5c330cbb8a34c' => ['sourced', 'The American Scholar (1837), par. 43'], // 2085 Ralph Waldo Emerson
        '8fa009af83b2b85ce7c1ec81a9fa5da4ffedc457' => ['sourced', 'Said to his nephew Billy James in 1902'], // 2094 Henry James
        '40c5a18e44bc9ab8ae25d03dfa3d70b8d6b3a26f' => ['sourced', 'My Heart\'s in the Highlands (1939)'], // 2101 William Saroyan
        '0a3806fe3f97e3edc8496d48c493f3452a1e2d16' => ['sourced', 'First Inaugural Address (1933) (the wording there is a little different)'], // 2103 Franklin D. Roosevelt
        '0b7348d63df8cb4cc21411f003c0cba87a761a7a' => ['sourced', 'Long Walk to Freedom (1995)'], // 2108 Nelson Mandela
        '7ff6c17d73495254b063c0025cd8d4889d19fbd4' => ['sourced', 'To My Daughters, With Love (1967), "My Neighbor\'s Son"'], // 2111 Pearl Buck
        '734748bd642db978aedfae75da78164baf0ba0db' => ['sourced', 'The Courage to Create (1975), Ch. 1: The Courage to Create'], // 2115 Rollo May
        'ddca26bd98ed12626ec7a7b5e7d864f68d2c9f26' => ['sourced', 'Letter to Fanny Bowditch, 22 October 1916 (the wording there is a little different)'], // 2123 Carl Jung
        '2c37afb9049632ed97bdb8cf91b82eaf6edd4044' => ['sourced', 'Sketches by Boz (1836-1837), Characters, Ch. 2: A Christmas Dinner (the wording there is a little different)'], // 2147 Charles Dickens
        'baa05d76ccc2e44bd780eb8f1cc468dabb18d1aa' => ['sourced', 'Illusions: The Adventures of a Reluctant Messiah (1977)'], // 2150 Richard Bach
        '12182a923b58890b6f3d61d8b33b979efc5b99cd' => ['sourced', 'Illusions: The Adventures of a Reluctant Messiah (1977)'], // 2151 Richard Bach
        '4fc24e5caedc1ae63be676f655142c00bbf2cdd5' => ['sourced', 'Sanctuary, (1903) part II, ch. IV'], // 2152 Edith Wharton
        '5d731c0cfcbc0461db156dffb51a0482df5fde0f' => ['unsure', 'It was in print in 1980 with no author.'], // 2155 Michelangelo
        '87dd31e717345eb8f465b60680f0511984fbd481' => ['sourced', 'Days of Grace: A Memoir (1994) (the wording there is a little different)'], // 2158 Arthur Ashe
        '7c9b8869987765567aa32944f8823af033481121' => ['sourced', 'Proclamation 3560 — Thanksgiving Day (5 November 1963)'], // 2162 John F. Kennedy
        'c0b969430bc7fc52fbec21de24ddfa38012f768f' => ['sourced', 'Journal, 11 November 1842'], // 2173 Ralph Waldo Emerson
        '867fc3c6c129583a0f2c4ed166255bd340397f53' => ['sourced', 'In The Illustrated London News (29 April 1922)'], // 2174 G. K. Chesterton
        '59a2792c2f228174d1915632a91b02f3b25cc468' => ['sourced', 'Oglethorpe University Commencement Address (22 May 1932)'], // 2176 Franklin D. Roosevelt
        '2cbce02e86d311070fee6bfb53dd28ac03788ec7' => ['wrong', 'It comes from the American writer Elbert Hubbard.'], // 2185 Marcus Aurelius
        '56833f66529d230ac36e7fafc831262afd4a0dd2' => ['sourced', 'in New York Journal-American, March 14, 1959'], // 2191 Jim Bishop
        '4a5f35dfc95bb29a8cee9d74140e9c965dd82ac9' => ['sourced', 'Managing (1985), Chapter Three (Experience and Cash)'], // 2199 Harold Geneen
        '25a23f8c2d278546effd023e8b2c72bf99b4714d' => ['sourced', 'The Skin of Our Teeth (1942), Sabina, Act One'], // 2201 Thornton Wilder
        '6cf45bcaa4a0b9d573bb40e6b67ae20fb1ef68fb' => ['sourced', 'The Complete Neurotic\'s Notebook (1981), Unclassified'], // 2216 Mignon McLaughlin
        '74e33b93ae475053c8d33ddbe2b2731cee751c46' => ['sourced', 'Aphorisms on Man (1788), No. 594'], // 2217 Johann Kaspar Lavater
        '251d5a87613005515b1928806b6d8c6ab475863f' => ['sourced', 'Tao Te Ching, chapter 17 (the wording there is a little different)'], // 2225 Laozi
        'bbd6677e0fd2d1a9867c9cf62feefe5fe4940b47' => ['sourced', 'A New Earth (2005)'], // 2231 Eckhart Tolle
        '1a0ce5b43599b1daa6b53b77c315b9e9eb50d071' => ['sourced', 'Diary, March 1937'], // 2240 Anaïs Nin
        '978ca8b51616482caa913a478e31c62f71744359' => ['sourced', 'Illusions: The Adventures of a Reluctant Messiah (1977)'], // 2259 Richard Bach
        '5a7b9ccbc131b9ff884e16aeb93671ebbb32d5c5' => ['sourced', 'The Wheel of Time (1998)'], // 2263 Carlos Castaneda
        '7ff6c3edd24194d0ed4bf415e74ec70a9cfc33f1' => ['sourced', 'The Gates of the Forest (1964)'], // 2266 Elie Wiesel
        'c9632a979d49955dc2dd4d0f0109fca1da4551cc' => ['sourced', 'Sweet Thursday (1954), Ch. 20'], // 2270 John Steinbeck
        '81b4aa5b6ac9e1fc91ab6e354e1518ea6e092afe' => ['sourced', 'The Coming of Age (1970), Conclusion'], // 2272 Simone de Beauvoir
        'd014954f212ccbf6e2f3dfa3c279775e9266587e' => ['sourced', 'Uh-Oh: Some Observations from Both Sides of the Refrigerator Door (2001) (the wording there is a little different)'], // 2286 Robert Fulghum
        'cdb86e367ae406499c0fb1ae3107694ca5d63621' => ['sourced', 'Samuel Longfellow (ed.) Final Memorials (Boston: Ticknor and Co., 1887) Ch. 19: Table-Talk'], // 2299 Henry Wadsworth Longfellow
        'fba982b70bcea73c0d62f3e70bf16aa967db0ed4' => ['sourced', 'The Cancer Journals (1980)'], // 2301 Audre Lorde
        '773099e0e54be8c072c050da74932f6621929a88' => ['wrong', 'A very similar line was credited to Carl Buehner in 1971.'], // 2309 Maya Angelou
        'c30fa10ce2e26f6c041cccf375d6d34244b83c29' => ['sourced', 'Meditations Divine and Moral (1664), 14'], // 2310 Anne Bradstreet
        'c4ba0c04e0ff743a5a90980b33d0090f9b89f636' => ['sourced', 'Thomas Jefferson: An Intimate History, ch. 1 (1974)'], // 2318 Fawn M. Brodie
        'd50eef4d8af61b2449de8be8c6aca1d1d119f3ee' => ['sourced', 'Where is Science Going? (1932), Is the external world real?'], // 2335 Max Planck
        'a44b7348eeb8be5ce102804484a7cae071879d6a' => ['sourced', 'Heroes and Hero-Worship (1840), The Hero as Divinity'], // 2337 Thomas Carlyle
        '7c19f3773e2d32b991c1cca9e1f387527d920c23' => ['sourced', 'Letter to Bushrod Washington (15 January 1783)'], // 2338 George Washington
        '36264038be2c79ca24c42172f156e37e1d714628' => ['sourced', 'Psychological Types, or, The Psychology of Individuation (1921), Ch. 1'], // 2349 Carl Jung
        '5214ab33bfcaff4007bf8ec49e2e542eef26baa1' => ['sourced', 'As You Like It, Act II, scene vii (the wording there is a little different)'], // 2352 William Shakespeare
        'f21e6d039bec2be0bad21b34cee8f34063100002' => ['sourced', 'Narrative of the Life of Frederick Douglass, An American Slave (1845), Ch. 5'], // 2354 Frederick Douglass
        '303c0669f6a99235f1ff72fd2f9f86b18d35660d' => ['wrong', 'The idea comes from St Francis de Sales.'], // 2356 Anatole France
        '2e5cf050a9e98eab346a283f386a22de63660e1f' => ['sourced', 'Journal, 27 October 1856'], // 2363 Henri-Frédéric Amiel
        'fa79163eb60b63c1867b6d9483c9704dfcae6ca7' => ['sourced', 'The Essential Charles Eastman (Ohiyesa): Light on the Indian World (2007)'], // 2365 Charles Eastman
        'c883b0b22a13d5d3a540d713c6cfd4c00440b6fe' => ['sourced', 'We Bereaved (1929)'], // 2396 Helen Keller
        '5c472dfcbb8c2f427aef06aa245d60e84049d1be' => ['sourced', 'You Learn by Living (1960), foreword'], // 2397 Eleanor Roosevelt
        '0f02aea7ca3e1b4bd08b95eb75040e364417cca5' => ['sourced', 'From a 1982 interview with Boston Globe journalist Marian Christy'], // 2405 Arnold Schwarzenegger
        '525856638c8cd99548682ad0b74f30a746f3e438' => ['sourced', '"Je ne parle pas français," from Bliss and Other Stories (1920)'], // 2409 Katherine Mansfield
        'be7f6b231928d29f316d6523f665521b30c0ef95' => ['sourced', 'The Spectator (1711–1714), No. 15 (March 17, 1711)'], // 2420 Joseph Addison
        '9420402c7cd223bb83e0faafe7f83dbf8d3a7b92' => ['sourced', 'Man\'s Search for Meaning'], // 2425 Viktor Frankl
        '53a610a7fe560f10714028036a2aec5dd596a71a' => ['sourced', 'From Are You the One for Me? (1992)'], // 2437 Barbara De Angelis
        '5b83fc9189ba95e20c0d13c9a5845fc1f72d9639' => ['sourced', '"Is Civilization Progress?" in Reader\'s Digest (July 1964)'], // 2439 Charles Lindbergh
        '5f7c07f182352a7e03558f4ce38bc1ae257c537a' => ['sourced', 'Illusions: The Adventures of a Reluctant Messiah (1977)'], // 2446 Richard Bach
        '1e0d6ad4c7b29d26499a3ec8532f5ef19df22627' => ['sourced', 'Virginibus Puerisque and Other Papers (1881), Crabbed Age and Youth'], // 2449 Robert Louis Stevenson
        'b7cc86161d25ca55c875b34b84baf9564dafca76' => ['sourced', 'Reflections on the Revolution in France (1790)'], // 2450 Edmund Burke
        '3af2fb5bceedce00605bb7b203c8d497880c503f' => ['sourced', 'The Sense of Wonder (1965)'], // 2462 Rachel Carson
        '8aad2745a6af2dc0efe49fdfcac9edfb880b3be0' => ['sourced', 'Illusions: The Adventures of a Reluctant Messiah (1977) (the wording there is a little different)'], // 2464 Richard Bach
        '38cdb9a941d5a02b2ed89acace215e21029fbd65' => ['sourced', 'Boswell\'s Life of Samuel Johnson, year 1755'], // 2470 Samuel Johnson
        '7723acd37cb2fc2571150d54d0e8cd14637cbcb1' => ['sourced', 'Walden (1854) (the wording there is a little different)'], // 2471 Henry David Thoreau
        'f0c30fd1c92f28556bc472ce81a162c61386ca7f' => ['sourced', 'The Book on the Taboo Against Knowing Who You Are (1966)'], // 2477 Alan Watts
        '91f889538f40d67729e531de9174f7613b7a18c3' => ['sourced', '"How To Lose Time And Money", July 2010'], // 2478 Paul Graham
        'd90d67842eabf269b1ee0b7f0c5f6f849e2eca91' => ['sourced', 'The Essence of Alan Watts (1977)'], // 2479 Alan Watts
        '37891fa56aee26dfd511e65a835fdd643f144cf9' => ['sourced', 'Unlimited Power (1986)'], // 2494 Tony Robbins
        'e07f6363dcf3b085f35ba61351579d145580c7cf' => ['sourced', 'Side Effects (1980), "The UFO Menace"'], // 2497 Woody Allen
        'c061e620f02889e7688e22b0c98ee429802f7c31' => ['sourced', 'Speech at Amherst College, 1963'], // 2529 John F. Kennedy
        '003f9440f2b07eb9d72ede101ff67d121b7d054e' => ['sourced', 'Letter to George Logan (12 November 1816)'], // 2531 Thomas Jefferson
        // App\Content\ClassicQuotes
        'b22036d0a33a29eae83bf54e9c842dae00f88db8' => ['sourced', 'Letter to John Adams (10 June 1815)'], // Thomas Jefferson
        'a5e6e32a54d9ffdf47e63143d61af2b48c4f2249' => ['sourced', 'Jacula Prudentum (1651)'], // George Herbert
        'e4aaae773053899e896b75d90d34fb17a0cbe4a4' => ['sourced', 'Society and Solitude (1870), Old Age'], // Ralph Waldo Emerson
        '98a3b8c09468cd8ecbda336838a9bda39d82f580' => ['sourced', 'Lady Holland\'s Memoir (1855), vol. I, ch. 9'], // Sydney Smith
        '14c85bbb74febd5f7af740e0144dec1d30ace824' => ['sourced', 'Last Essays of Elia (1833), Detached Thoughts on Books and Reading'], // Charles Lamb
        '7302e5504c4150f45f296a68a11f26e91e57366d' => ['sourced', 'On Heroes, Hero-Worship, and the Heroic in History (1841), The Hero as Man of Letters'], // Thomas Carlyle
        '513511012600630284ecf61597cb07d7d4ae16d9' => ['sourced', 'Public Good (1780)'], // Thomas Paine
        'f0f7f925f1d1264c74bc0fd76e4645c44f374a99' => ['sourced', 'The Rambler, No. 103 (12 March 1751)'], // Samuel Johnson
        '31cdc519f36a57ee225c6cbc4af0894eb5dd71f9' => ['sourced', 'Essays, Of Studies'], // Francis Bacon
        '773cd5abf94173d3401ec7a7db44795af481f6ce' => ['sourced', 'Essay "The Sick Chamber" (August 1830)'], // William Hazlitt
        'f00551e2b9f9d72f0e5bc0869651d1fa56857049' => ['sourced', 'The Tables Turned, in Lyrical Ballads (1798)'], // William Wordsworth
        '30ff146536de263dbeaefd999c41bee9024994ee' => ['sourced', 'Endymion (1880), ch. 61'], // Benjamin Disraeli
        '251c3ef803aaf537cdfa5f94ca0608c7d1bf84d9' => ['sourced', 'Speech in the House of Commons (11 March 1873)'], // Benjamin Disraeli
        '2a407672cdf59a17b583349ac674c89aeb6a98df' => ['sourced', 'Table-Talk (1857)'], // Henry Wadsworth Longfellow
        '4aaabbeb7b63ccc08d1759b2259605b51bea4d09' => ['sourced', 'Meditations, Book III, 5 (translated by George Long)'], // Marcus Aurelius
        'e2b039256c3c461aaf20eed12f8ad68d43779379' => ['sourced', 'The Moral Sayings of Publius Syrus, maxim 237'], // Publilius Syrus
        'eec7bd5225e6359602a02c118d2fd050272a1d50' => ['sourced', 'Speech at Aylesbury (1865)'], // Benjamin Disraeli
        '81823bcc2a20ace804342077fb8ee403408e7bb3' => ['sourced', 'The Pearl of Orr\'s Island (1862)'], // Harriet Beecher Stowe
        '62e8e1f935deb2519e1e8b945de6dd1bf89d9bf8' => ['sourced', 'Auguries of Innocence'], // William Blake
        'c627a6cff7b8cdd44a53cefa3caddf9ece9b9e65' => ['sourced', 'The Conduct of Life (1860), Worship'], // Ralph Waldo Emerson
        '6245a76b244c4715d35a579cfaa5d550654070f0' => ['sourced', 'The Stones of Venice (1853), vol. III, ch. 2'], // John Ruskin
        'c85342ab7253c201b0b7291c665e648e3429ca91' => ['sourced', 'Letter to Henry Lee (15 May 1826)'], // Thomas Jefferson
        '8943eadb21b60b785ae58ca7308084c35608c946' => ['sourced', 'Speech on Emancipation in the District of Columbia (1885)'], // Frederick Douglass
        '031d1fbdce469e0189a6c9f0ebe24d17f0fab65c' => ['sourced', 'Catriona (1893), ch. 11'], // Robert Louis Stevenson
        '84f1c69a7291a203f9584b159d79bb21f591e284' => ['sourced', 'The Hind and the Panther (1687), Part I'], // John Dryden
        'f5ed6dbb07da8c069cf76381f54f0208f289233c' => ['sourced', 'Letters and Social Aims (1876), Progress of Culture'], // Ralph Waldo Emerson
        '8c47d64ba536ac3f83306899e1525ab9b587f935' => ['sourced', 'Letters and Social Aims (1876), Poetry and Imagination'], // Ralph Waldo Emerson
        '537155ceccdb7edd0b6bc54e357b78f9b4639391' => ['sourced', 'Letter to Benjamin Bailey (22 November 1817)'], // John Keats
        '309ef8d33a882452480bfa369c9d8624e2bdc09e' => ['sourced', 'The Writing of Fiction (1925), ch. 1'], // Edith Wharton
        'c2ef7ae701e5b0a4ab5c0186e188353a03655086' => ['sourced', 'The Two Paths (1859), Lecture II'], // John Ruskin
        '3f37f9c9fe570766173ad65931d9ff7680616ce9' => ['sourced', 'A Defence of Poetry (1821)'], // Percy Bysshe Shelley
        'e8ac18d04fe6f619c996c1eceee3bd71ee711269' => ['sourced', 'Conjectures on Original Composition (1759)'], // Edward Young
        'cabd1adbeab67e51b7e469a0dca7dc8fa6d61a1c' => ['sourced', 'The Plain Speaker (1826), On Application to Study'], // William Hazlitt
        'e0cbee029b9dba412b826713df5d4dd8291102ff' => ['sourced', 'Contarini Fleming (1832), Part 4, ch. 5'], // Benjamin Disraeli
        '96f6c10e3a5cf792007dd021a77cc65d92c8e753' => ['sourced', 'Pearls of Thought (1881)'], // Joseph Joubert
        '09e32e5a94d903fda06a7ef1087c3347850d4f4f' => ['sourced', 'Pearls of Thought (1881)'], // Joseph Joubert
        'e765145f2a863304f8dc1e0db2f741424ff14a8f' => ['sourced', 'Physics and Politics (1872), No. V, The Age of Discussion'], // Walter Bagehot
        'e2997bd8ca2d95d6d8ce8035ae2d1f0c2718cb90' => ['sourced', 'The Middle Years (1893)'], // Henry James
        'a9e2cee9df8509d20617e0d6ae281a4591ab0696' => ['sourced', 'An Essay on Criticism (1711)'], // Alexander Pope
        'decef22ce1bdd9357f96dc1a7e1b0ac4d8115618' => ['sourced', 'Jerusalem, plate 91'], // William Blake
        '7b238a1c8980f88b64d2f0aaef862f0c38c68cb5' => ['sourced', 'James Boswell, The Journal of a Tour to the Hebrides (1785)'], // Samuel Johnson
        '638b5d87b5d9d5600d7b451f40380e50c8a56e58' => ['sourced', 'The Tenant of Wildfell Hall (1848), ch. 32'], // Anne Brontë
        '31873d99bbcdef8a56f947de091eb1758c62f703' => ['sourced', 'The Story of My Life and Work (1900), ch. 15'], // Booker T. Washington
        '67e6339bd85bccb2acbb6706c4d49e9d81b2cf69' => ['sourced', 'Essay "Biography" (1832)'], // Thomas Carlyle
        '0ba067ca3754d70a55d0a15ee0af8a071b35aa4a' => ['sourced', 'Middlemarch (1871–1872), ch. 72'], // George Eliot
        'afd8fab9b854b2095642e18c7664f63f0b086116' => ['sourced', 'The Merchant of Venice, Act V, scene 1'], // William Shakespeare
        'e7b901464e1045715bda61e17eb8c24f81dd7cd9' => ['sourced', 'The Merchant of Venice, Act IV, scene 1'], // William Shakespeare
        'd3aa12997d6ded7a8cce5170dc32f43d98800e72' => ['sourced', 'Lines Composed a Few Miles above Tintern Abbey (1798)'], // William Wordsworth
        '6f1bf6b89c5e2adbac7c1dfecadf3e31b2ed74f0' => ['sourced', 'Meditations, Book VIII, 59 (translated by George Long)'], // Marcus Aurelius
        'e401cc357b55669f298696db4669e4af5dd03e37' => ['sourced', 'Our Mutual Friend (1865), Book III, ch. 9'], // Charles Dickens
        '42a3fdfe00e1ee59065e4fbea07350be9985ffd8' => ['sourced', 'Stray Birds (1916), 219'], // Rabindranath Tagore
    ];

    public static function for(string $body): ?array
    {
        return self::ALL[Quote::hashFor($body)] ?? null;
    }

    /** @return array<int, string> */
    public static function hashes(string $kind): array
    {
        return array_keys(array_filter(self::ALL, fn ($c) => $c[0] === $kind));
    }

    /** Lists open with the quotes that have a source. */
    public static function sourcedFirst($query): void
    {
        $h = self::hashes('sourced');
        $query->orderByRaw('case when hash in ('.implode(',', array_fill(0, count($h), '?')).') then 0 else 1 end', $h);
    }

    /** @return array{sourced: int, wrong: int, unsure: int} */
    public static function tally(array $bodies): array
    {
        $n = ['sourced' => 0, 'wrong' => 0, 'unsure' => 0];
        foreach ($bodies as $b) {
            if ($c = self::for($b)) {
                $n[$c[0]]++;
            }
        }

        return $n;
    }
}
