<?php
###############################################################################
##
##  [original] PURPOSE:  Generate an easy to remember temporary password.
##
##  AUTHOR:   JustAnotherSysadmin
##  
##  CREATED ON:  2019-08-08
##  LAST UPDATED: 2026-12-01: added DISA STIG-Compliant Password Generator
##
##
###############################
#



##############################################################################
##   ____                                        _        _   _
##  |  _ \  ___   ___ _   _ _ __ ___   ___ _ __ | |_ __ _| |_(_) ___  _ __
##  | | | |/ _ \ / __| | | | '_ ` _ \ / _ \ '_ \| __/ _` | __| |/ _ \| '_ \
##  | |_| | (_) | (__| |_| | | | | | |  __/ | | | || (_| | |_| | (_) | | | |
##  |____/ \___/ \___|\__,_|_| |_| |_|\___|_| |_|\__\__,_|\__|_|\___/|_| |_|
##
##     _    _   _ ____       ____       __
##    / \  | \ | |  _ \     |  _ \ ___ / _| ___ _ __ ___ _ __   ___ ___
##   / _ \ |  \| | | | |    | |_) / _ \ |_ / _ \ '__/ _ \ '_ \ / __/ _ \
##  / ___ \| |\  | |_| |    |  _ <  __/  _|  __/ | |  __/ | | | (_|  __/
## /_/   \_\_| \_|____/     |_| \_\___|_|  \___|_|  \___|_| |_|\___\___|
##
###############################################################################
#
#  How TO - Copy Text to Clipboard:  https://www.w3schools.com/howto/howto_js_copy_clipboard.asp
#  Hoverable table:   https://www.w3schools.com/css/css_table.asp
#  CSS Fonts:  https://www.w3schools.com/css/css_font.asp


##############################################################################
##   _____ _   _ _   _  ____ _____ ___ ___  _   _ ____
##  |  ___| | | | \ | |/ ___|_   _|_ _/ _ \| \ | / ___|
##  | |_  | | | |  \| | |     | |  | | | | |  \| \___ \
##  |  _| | |_| | |\  | |___  | |  | | |_| | |\  |___) |
##  |_|    \___/|_| \_|\____| |_| |___\___/|_| \_|____/
##
###############################################################################

function getRandomAnimal() {
        $TheAnimals = array("Aardvark","Albatross","Alligator","Alpaca","Angelfish","Ant","Anteater","Antelope","Ape","Armadillo","Baboon","Badger","Bandicoot","Barb","Barnacle","Barracuda","Bat","Beagle","Bear","Beaver","Bee","Beetle","Bird","Bison","Bloodhound","Boar","Bobcat","Bombay","Bongo","Bonobo","Booby","Buffalo","Bulldog","Bullfrog","Butterfly","Camel","Cat","Caterpillar","Catfish","Cattle","Cheetah","Chicken","Chipmunk","Cichlid","Clam","Cobra","Cockroach","Cod","Collie","Coral","Cormorant","Cougar","Cow","Coyote","Crab","Crane","Crocodile","Crow","Cuttlefish","Dachshund","Dalmatian","Deer","Dhole","Dingo","Dog","Dogfish","Dolphin","Donkey","Dove","Duck","Eagle","Earwig","Eel","Elephant","Elk","Emu","Falcon","Ferret","Finch","Fish","Fly","Fox","Frog","Panda","Gibbon","Giraffe","Goat","Goldfinch","Goldfish","Goose","Gopher","Gorilla","Grasshopper","Greyhound","Guppy","Hamster","Hare","Harrier","Hawk","Hedgehog","Heron","Herring","Hippopotamus","Hornet","Horse","Human","Hummingbird","Hyena","Iguana","Impala","Insect","Jackal","Jaguar","Jay","Jellyfish","Kangaroo","Kingfisher","Kiwi","Koala","Ladybird","Lapwing","Lark","Lemming","Lemur","Leopard","Liger","Lion","Lionfish","Lizard","Llama","Lobster","Locust","Louse","Lynx","Lyrebird","Macaw","Magpie","Mallard","Mayfly","Meerkat","Millipede","Mink","Mole","Molly","Mongoose","Mongrel","Monkey","Moose","Mosquito","Moth","Mouse","Mule","Newt","Nightingale","Ocelot","Octopus","Opossum","Ostrich","Otter","Owl","Ox","Oyster","Panther","Parrot","Partridge","Peacock","Peafowl","Pelican","Penguin","Persian","Pheasant","Pig","Pike","Piranha","Platypus","Pony","Poodle","Porcupine","Porpoise","Possum","Prawn","Puffin","Pug","Puma","Quail","Rabbit","Raccoon","Rail","Ram","Rat","Rattlesnake","Raven","Reindeer","Rhinoceros","Robin","Rook","Rottweiler","Salamander","Salmon","SandDollar","Sandpiper","Sardine","Scorpion","Seahorse","Seal","Shark","Sheep","Shrew","Shrimp","Skunk","Sloth","Snail","Snake","Snowshoe","Somali","Sparrow","Spider","Sponge","Squid","Squirrel","Starfish","Starling","Stingray","Stinkbug","Stork","Swallow","Swan","Tang","Termite","Tetra","Tiger","Toad","Tortoise","Toucan","Trout","Turkey","Turtle","Viper","Vulture","Wallaby","Walrus","Warthog","Wasp","Weasel","Whale","Wolf","Wombat","Woodpecker","Worm","Wren","Yak","Zebra","Zonkey");
        #var_dump($TheAnimals);
        $randIndex = array_rand($TheAnimals);
        $myAnimal = $TheAnimals[$randIndex];
        return $myAnimal;
} //getRandomAnimal();


function getRandomEmotion() {
	$TheEmotions = array("Accepting","Admireable","Adoring","Affectate","Afraid","Agitated","Agonizing","Aggressive","Alarmed","Alienating","Amazing","Ambivalent","Amusing","Angry","Anguished","Annoyed","Anticipating","Anxious","Apathetic","Apprehensive","Arrogant","Assertive","Astonished","Attentive","Attractive","Averse","Awed","Baffled","Bewildered","Bitter","Bittersweet","Blissful","Bored","Brazen","Brooding","Calm","Carefree","Careless","Caring","Charitable","Cheeky","Cheerfulness","Claustrophobic","Coercive","Comfortable","Confident","Confused","Contemptful","Contented","Courageous","Cowardly","Cruel","Curious","Cynical","Dazed","Dejected","Delighted","Demoralized","Depressed","Desireable","Despaired","Determined","Disappointed","Disbeliving","Discombobulated","Discomforted","Discontent","Disgruntled","Disgust","Disheartened","Dislikable","Dismayed","Disoriented","Dispirited","Displeasured","Distractable","Distressed","Disturbed","Domineering","Doubtful","Dreadful","Driven","Dumbstruck","Eager","Ecstatic","Elative","Embarrassed","Empathatic","Enchanted","Enjoyed","Enlightened","Ennui","Enthusiastic","Envious","Empathetic","Euphoric","Exasperated","Excited","Expecting","Fascinating","Fearful","Flakey","Focused","Fond","Friendly","Frightened","Frustrated","Furious","Gleeful","Gloomy","Glum","Grateful","Greedy","Grief-filled","Grouchy","Grumpy","Guilty","Happy","Hateful","Helpless","Homesick","Hopeful","Hopeless","Horrified","Hospitable","Humiliated","Humility","Hurt","Hysterical","Idle","Impatient","Indiffert","Indignant","Infatuated","Infuriated","Insecure","Insightful","Insulted","Interested","Intrigued","Irritated","Isolated","Jealous","Jovial","Joyous","Jubilated","Kind","Lazy","Likable","Loathing","Lonely","Longing","Loopy","Lovly","Lustful","Mad","Melancholy","Miserable","Miserliness","Mixed-up","Modest","Moody","Mortified","Mystified","Nasty","Nauseated","Negative","Neglectful","Nervous","Nostalgic","Numb","Obstinate","Offended","Optimistic","Outragous","Overwhelmed","Panicked","Paranoid","Passioniate","Patient","Pensive","Perplexed","Persevering","Pessimistic","Pitiful","Pleased","Pleasured","Polite","Positive","Possessive","Powerless","Prideful","Puzzled","Raging","Rash","Rattled","Regretful","Rejected","Relaxed","Relieved","Reluctant","Remorseful","Resenting","Resigned","Restless","Revolting","Ruthless","Sad","Satisfied","Scared","Schadenfreuded","Scornful","Self-caring","Self-compassionate","Self-confident","Self-conscious","Self-critical","Self-loathing","Self-motivated","Self-pity","Self-respecting","Self-understanding","Sentimentality","Serenity","Shameful","Shameles","Shocked","Smug","Sorrowful","Spiteful","Stressed","Strong","Stubborn","Stuck","Submissive","Suffering","Sullenness","Surprised","Suspensful","Suspicious","Sympathy","Tenderness","Tension","Terror","Thankful","Thrilled","Tired","Tolerant","Tormented","Triumphant","Troubled","Trusting","Uncertain","Undermined","Uneasy","Unhappy","Unnerved","Unsettled","Unsure","Upset","Vengeful","Vicious","Vigilant","Vulnerable","Weak","Woeful","Worried","Worthy","Wrath");
	$randIndex = array_rand($TheEmotions); 
        $myEmotion = $TheEmotions[$randIndex];
	//$myEmotion = "Happy";
	return $myEmotion;
} //getRandomEmotion

function getRandomColor() {
        $TheColors = array("Red", "Orange", "Yellow", "Green", "Cyan", "Blue", "Indigo", "Violet", "Purple", "Magenta", "Pink", "Brown", "White", "Gray", "Black");
        #var_dump($TheColors);
        $randIndex = array_rand($TheColors);
        $myColor = $TheColors[$randIndex];
        return $myColor;
} //getRandomColor();

function getRandomSymbol() {
        $zarray = array("", "#", "$");
        #var_dump($TheColors);
        $randIndex = array_rand($zarray);
        $mychar = $zarray[$randIndex];
        return $mychar;
} //getRandomSymbol();

function getRandomNum($length = 1) {
	//return 4;
	$znum = '';
	for ($i = 0; $i < $length; $i++) { 
		$znum .= random_int(0, 9); 
	}
	return $znum;
}

function getRandomUnicode() {
        $zarray = array("ðŸ“–", "ãƒ„", "ã‹¡", "ìœ ", "ðŸ’¾", "ðŸ’©", "ðŸ‚", "ðŸŒŽ", "ðŸ˜€", "ðŸ˜Ž");
        $randIndex = array_rand($zarray);
        $mychar = $zarray[$randIndex];
        return $mychar;
}


function getRandomPunc() {
        $zarray = array("", "!", "?", ".");
        $randIndex = array_rand($zarray);
        $mychar = $zarray[$randIndex];
        return $mychar;
}

function getEmotionOrColor() {
        $zarray = array(getRandomColor(),getRandomEmotion());
        //$zarray = array(getRandomEmotion());
        //$zarray = array(getRandomColor());
        $randIndex = array_rand($zarray);
        $EoC = $zarray[$randIndex];
        return $EoC;
}

function getMyRandomPass() {
        //$mypass = getRandomSymbol().getRandomNum().getRandomColor().getRandomAnimal().getRandomPunc();
        $mypass = getRandomSymbol().getRandomNum().getEmotionOrColor().getRandomAnimal().getRandomPunc();
        return $mypass;
}

#################################################################################################################
# DISA STIG-Compliant Password Generator
# Meets requirements per STIG controls V-220712, V-220713, V-220714, V-220715
#################################################################################################################


function generateSTIGPassword(int $length = 15): string
{
    if ($length < 15) {
        throw new InvalidArgumentException('STIG requires a minimum password length of 15 characters.');
    }

    $uppercase  = 'ABCDEFGHJKLMNPQRSTUVWXYZ';   // Removed I, O (visually ambiguous)
    $lowercase  = 'abcdefghjkmnpqrstuvwxyz';     // Removed i, l, o
    $digits     = '23456789';                     // Removed 0, 1 (visually ambiguous)
    $special    = '!@#$%^&*()-_=+[]{}|;:,.<>?';

    $allChars = $uppercase . $lowercase . $digits . $special;

    while (true) {
        $password = [];

        // Guarantee at least one character from each required class
        $password[] = $uppercase[random_int(0, strlen($uppercase) - 1)];
        $password[] = $uppercase[random_int(0, strlen($uppercase) - 1)];
        $password[] = $lowercase[random_int(0, strlen($lowercase) - 1)];
        $password[] = $lowercase[random_int(0, strlen($lowercase) - 1)];
        $password[] = $digits[random_int(0, strlen($digits) - 1)];
        $password[] = $digits[random_int(0, strlen($digits) - 1)];
        $password[] = $special[random_int(0, strlen($special) - 1)];
        $password[] = $special[random_int(0, strlen($special) - 1)];

        // Fill remaining positions with random characters from all classes
        for ($i = count($password); $i < $length; $i++) {
            $password[] = $allChars[random_int(0, strlen($allChars) - 1)];
        }

        // Shuffle to remove predictable positioning of required characters
        shuffle($password);

        $candidate = implode('', $password);

        if (isSTIGCompliant($candidate)) {
            return $candidate;
        }
        // If it fails validation (e.g. consecutive chars), loop and try again
    }
}

function isSTIGCompliant(string $password): bool
{
    // 1. Minimum length of 15
    if (strlen($password) < 15) {
        return false;
    }

    // 2. At least 1 uppercase letter
    if (!preg_match('/[A-Z]/', $password)) {
        return false;
    }

    // 3. At least 1 lowercase letter
    if (!preg_match('/[a-z]/', $password)) {
        return false;
    }

    // 4. At least 1 digit
    if (!preg_match('/[0-9]/', $password)) {
        return false;
    }

    // 5. At least 1 special character
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        return false;
    }

    // 6. No more than 2 consecutive identical characters
    if (preg_match('/(.)\1{2,}/', $password)) {
        return false;
    }

    // 7. No character class exceeds 50% of total length (organizational best practice)
    $len = strlen($password);
    $maxAllowed = (int) floor($len * 0.50);

    preg_match_all('/[A-Z]/', $password, $upper);
    preg_match_all('/[a-z]/', $password, $lower);
    preg_match_all('/[0-9]/', $password, $nums);
    preg_match_all('/[^A-Za-z0-9]/', $password, $spec);

    if (count($upper[0]) > $maxAllowed) return false;
    if (count($lower[0]) > $maxAllowed) return false;
    if (count($nums[0])  > $maxAllowed) return false;
    if (count($spec[0])  > $maxAllowed) return false;

    return true;
}

function printPasswordReport(string $password): void
{
    // Encode < and > (and other HTML special chars) so they render safely in a browser
    $safe = htmlspecialchars($password, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    echo "Generated Password : {$safe}\n";
    echo "Length             : " . strlen($password) . "\n";
    echo "Uppercase          : " . preg_match_all('/[A-Z]/', $password) . "\n";
    echo "Lowercase          : " . preg_match_all('/[a-z]/', $password) . "\n";
    echo "Digits             : " . preg_match_all('/[0-9]/', $password) . "\n";
    echo "Special Characters : " . preg_match_all('/[^A-Za-z0-9]/', $password) . "\n";
    echo "STIG Compliant     : " . (isSTIGCompliant($password) ? 'YES' : 'NO') . "\n";
}



#############################################
##   __  __    _    ___ _   _
##  |  \/  |  / \  |_ _| \ | |
##  | |\/| | / _ \  | ||  \| |
##  | |  | |/ ___ \ | || |\  |
##  |_|  |_/_/   \_\___|_| \_|
#
#############################################
#



$myColumnsCount = "3";
$myRowsCount = "30";

echo "<!DOCTYPE html>
<html>
  <head>
    <meta http-equiv=\"content-type\" content=\"text/html; charset=UTF-8\">
    <title>Randomish Passwords</title>
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
    <style>
      body {
           background: #000000;
      }
      .myTitle {
           font-size:18px;
           font-weight: bold;
           #font-style: italic;
           font-family: \"Allerta\", sans-serif;
      }
      .myName {
           color: grey;
           font-size:8px;
           #font-weight: bold;
           font-style: italic;
           font-family: \"Allerta\", sans-serif;
      }
      .myPass {
           color: black;
           font-size:14px;
           #font-weight: bold;
           #font-style: italic;
           font-family: \"Lucida Console\", monospace;
      }
      table {
        border: 1px solid black;
        padding: 5px;
        text-align: center;
        background: #FFFFFF;
      }
      tr:nth-child(even) {background-color: #f2f2f2;}
      th {
        background-color: #4CAF50;
        color: white;
      }
      td {
        text-align: center;
        vertical-align: middle;
        padding: 5px;
      }
      td:hover {
        background: #edc1b9;
      }
    </style>
  </head>
  <body>
    <table id=\"theTable\">
      <tbody>
";

###########################################################################


echo "
        <tr>
          <th colspan=\"".$myColumnsCount."\" class=\"myTitle\">Random 6 digit PINs</th>
        </tr>
";

$myRowsCount = "2";

# random numbers
# rows
for ($i = 1; $i <= $myRowsCount; $i++) {
        echo "        <tr>\n";
        # columns
        for ($y = 1; $y <= $myColumnsCount; $y++) {
                echo "          <td>";
                echo "<span class=\"myPass\">".getRandomNum(6)."</span></td>\n";
        } //columns
        echo "        </tr>\n";
} //rows



###########################################################################


echo "
        <tr>
          <th colspan=\"".$myColumnsCount."\" class=\"myTitle\">Random 9 digit PINs</th>
        </tr>
";

$myRowsCount = "2";

# random numbers
# rows
for ($i = 1; $i <= $myRowsCount; $i++) {
        echo "        <tr>\n";
        # columns
        for ($y = 1; $y <= $myColumnsCount; $y++) {
                echo "          <td>";
                echo "<span class=\"myPass\">".getRandomNum(9)."</span></td>\n";
        } //columns
        echo "        </tr>\n";
} //rows


###########################################################################

echo "
        <tr>
          <th colspan=\"".$myColumnsCount."\" class=\"myTitle\">DISA STIG Compliant</th>
        </tr>
";

$myRowsCount = "2";

# random numbers
# rows
for ($i = 1; $i <= $myRowsCount; $i++) {
        echo "        <tr>\n";
        # columns
        for ($y = 1; $y <= $myColumnsCount; $y++) {
                echo "          <td>";
		echo "<span class=\"myPass\"><code>";
try {
    $password = generateSTIGPassword(16); // 16-char password (minimum is 15)
    #printPasswordReport($password);
 
    // Encode < and > (and other HTML special chars) so they render safely in a browser
    $safe = htmlspecialchars($password, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
 
    echo $safe;
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
}

		echo "</code></span></td>\n";
        } //columns
        echo "        </tr>\n";
} //rows




###########################################################################



echo "
        <tr>
          <th colspan=\"".$myColumnsCount."\" class=\"myTitle\">Pseudo Semi-Random Temporary Passwords</th>
        </tr>
";

$myRowsCount = "20";

# Random passwords
# rows
for ($i = 1; $i <= $myRowsCount; $i++) {
        echo "        <tr>\n";
        # columns
        for ($y = 1; $y <= $myColumnsCount; $y++) {
                echo "          <td>";
                echo "<span class=\"myPass\">".getMyRandomPass()."</span></td>\n";
        } //columns
        echo "        </tr>\n";
} //rows



###########################################################################



echo "
        <tr>
          <th colspan=\"".$myColumnsCount."\" class=\"myTitle\">Pseudo Semi-Random Temporary Passwords with Unicode Characters</th>
        </tr>
";


$myRowsCount = "5";

# Random passwords with Unicode
# rows
for ($i = 1; $i <= $myRowsCount; $i++) {
        echo "        <tr>\n";
        # columns
        for ($y = 1; $y <= $myColumnsCount; $y++) {
                echo "          <td>";
                echo "<span class=\"myPass\">".getMyRandomPass().getRandomUnicode()."</span></td>\n";
        } //columns
        echo "        </tr>\n";
} //rows


###########################################################################

echo "
      </tbody>
    </table>
    <span class=\"myName\">Source at: <a href=\"https://github.com/JustAnotherSysadmin/EasyPasswordPHP\">https://github.com/JustAnotherSysadmin/EasyPasswordPHP</a>
    </span>
";

echo " 

<!-- This script by Kat Dodd.  Thanks Kat. -->

  <script>
    const table = document.getElementById('theTable');

    table.addEventListener('click', function(event) {
      const cell = event.target;
      if (cell.tagName === 'TD') {
        const text = cell.textContent;

        navigator.clipboard.writeText(text)
          .then(() => {
            <!--alert(`Copied: \"\${text}\"`);-->
          })
          .catch(err => {
            console.error('Copy failed', err);
          });
      }
    });
  </script>
    </body>
</html>
";


### End PHP
?>

