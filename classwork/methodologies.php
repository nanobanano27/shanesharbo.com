<?php
require __DIR__ . '/common.php';
$title = 'Web Development Methodologies';
include __DIR__ . '/../header.php';
include __DIR__ . '/../leftmenu.php';

// These sections appear once their files are in classwork/images/
$waterfall = picture('waterfall.png', 'Waterfall SDLC');
$agile = picture('agile.png', 'Agile SDLC');

// Pie chart: phase, percent of the project, slice color, number color
$phases = [
    ['Analysis', 25, '#1b2a49', '#fff'],
    ['Design', 25, '#475569', '#fff'],
    ['Development', 25, '#e83ecb', '#000'],
    ['Testing', 15, '#22d3ee', '#000'],
    ['Launch/Maintain', 10, '#a3b1c2', '#000'],
];

// A point on a circle around the middle of the chart; $percent 0 is the top, going clockwise
function pie_point(float $percent, float $radius): string
{
    $angle = deg2rad($percent * 3.6 - 90);
    return round(150 + $radius * cos($angle), 2) . ' ' . round(150 + $radius * sin($angle), 2);
}
?>

<main class="classwork">
    <h1>Web Development Methodologies</h1>

    <h2>What is the web development process?</h2>
    <p class="long-text">Web development generally runs through planning and requirements, design, choosing the tech stack and architecture, building the front end and back end, testing across functionality, browsers, and performance, deploying to a hosting platform, and then maintaining and iterating after launch. Teams often work in Agile sprints rather than a strict sequence, though waterfall suits projects with fixed requirements.</p>

    <h2>SDLCs and Project Management</h2>
    <p class="long-text">The Software Development Life Cycle (SDLC) is a structured framework for building software, moving through stages such as requirements gathering, design, implementation, testing, deployment, and maintenance. Like web development, it can be followed in a strict sequence or adapted to iterative models such as Agile, depending on how well the project’s requirements are known up front.</p>

    <?php if ($waterfall): ?>
        <h2>Traditional Waterfall SDLC Methodology</h2>
        <p><?= $waterfall ?></p>
    <?php endif; ?>

    <?php if ($agile): ?>
        <h2>Agile Methodology</h2>
        <p><?= $agile ?></p>
    <?php endif; ?>

    <h2>Web Development Phases</h2>
    <div class="pie-chart">
        <svg viewBox="0 0 300 300" role="img" aria-label="Pie chart of web development phases. The list gives the values.">
            <?php
            $start = 0;
            foreach ($phases as $i => [$name, $percent, $color, $textColor]) {
                $end = $start + $percent;
                $large = $percent > 50 ? 1 : 0;
                [$x, $y] = explode(' ', pie_point($start + $percent / 2, 95));
                echo '<g><title>' . htmlspecialchars("$name: $percent%") . '</title>'
                    . "<path fill=\"$color\" d=\"M150 150 L" . pie_point($start, 145)
                    . " A145 145 0 $large 1 " . pie_point($end, 145) . ' Z"/>'
                    . "<text x=\"$x\" y=\"$y\" fill=\"$textColor\">" . ($i + 1) . "</text></g>
";
                $start = $end;
            }
            ?>
        </svg>
        <ol>
            <?php foreach ($phases as $i => [$name, $percent, $color]): ?>
                <li><span class="swatch" style="background: <?= $color ?>;"></span><?= $i + 1 ?>. <?= htmlspecialchars($name) ?>: <strong><?= $percent ?>%</strong></li>
            <?php endforeach; ?>
        </ol>
    </div>

    <h2>Search Sites</h2>
    <form action="search.php" method="get">
        <p>
            <label for="site">Site to search</label><br>
            <select id="site" name="site">
                <option value="google">Google Web</option>
                <option value="googlei">Google Images</option>
                <option value="duck">DuckDuckGo</option>
                <option value="wiki">Wikipedia</option>
            </select>
        </p>
        <p>
            <label for="terms">Search term(s)</label><br>
            <input type="text" id="terms" name="terms" maxlength="25" required>
        </p>
        <p><input type="submit" value="Submit"></p>
    </form>

    <h2>Michigan Senators</h2>
    <p>
        Data updated 10/13/26 from
        <a href="https://senate.michigan.gov/senators/all-senators/">senate.michigan.gov</a>
    </p>
    <p>
        <label for="myInput">Filter the list</label><br>
        <input id="myInput" type="text" placeholder="Enter search text...">
    </p>
    <div class="table-scroll">
        <table>
            <thead>
            <tr><th>Name</th><th>Address</th><th>Contact</th><th>Email</th></tr>
            </thead>
            <tbody id="myTable">
            <tr><td>Thomas A Albert</td><td>Suite 4500, Binsfeld Office Building</td><td>(517)-373-1734</td><td><a href="mailto:SenTAlbert@senate.michigan.gov">SenTAlbert@senate.michigan.gov</a></td></tr>
            <tr><td>Sarah E Anthony</td><td>S-324, Capitol Building</td><td>(517)-373-6960</td><td><a href="mailto:SenSAnthony@senate.michigan.gov">SenSAnthony@senate.michigan.gov</a></td></tr>
            <tr><td>Rosemary Bayer</td><td>Suite 3100, Binsfeld Office Building</td><td>(517)-373-2417</td><td><a href="mailto:SenRBayer@senate.michigan.gov">SenRBayer@senate.michigan.gov</a></td></tr>
            <tr><td>Joseph N Bellino, Jr.</td><td>Suite 5300, Binsfeld Office Building</td><td>(517)-373-5932</td><td><a href="mailto:SenJBellino@senate.michigan.gov">SenJBellino@senate.michigan.gov</a></td></tr>
            <tr><td>Winnie Brinks</td><td>S-102, Capitol Building</td><td>(517)-373-1801</td><td><a href="mailto:SenWBrinks@senate.michigan.gov">SenWBrinks@senate.michigan.gov</a></td></tr>
            <tr><td>Jon C Bumstead</td><td>Suite 4600, Binsfeld Office Building</td><td>(517)-373-1635</td><td><a href="mailto:SenJBumstead@senate.michigan.gov">SenJBumstead@senate.michigan.gov</a></td></tr>
            <tr><td>Darrin Camilleri</td><td>S-2, Capitol Building</td><td>(517)-373-7918</td><td><a href="mailto:SenDCamilleri@senate.michigan.gov">SenDCamilleri@senate.michigan.gov</a></td></tr>
            <tr><td>Mary Cavanagh</td><td>Suite 6500, Binsfeld Office Building</td><td>(517)-373-7748</td><td><a href="mailto:SenMCavanagh@senate.michigan.gov">SenMCavanagh@senate.michigan.gov</a></td></tr>
            <tr><td>Stephanie Chang</td><td>Suite 4100, Binsfeld Office Building</td><td>(517)-373-7346</td><td><a href="mailto:SenSChang@senate.michigan.gov">SenSChang@senate.michigan.gov</a></td></tr>
            <tr><td>John Cherry</td><td>Suite 3600, Binsfeld Office Building</td><td>(517)-373-0142</td><td><a href="mailto:SenJCherry@senate.michigan.gov">SenJCherry@senate.michigan.gov</a></td></tr>
            <tr><td>Kevin Daley</td><td>Suite 5200, Binsfeld Office Building</td><td>(517)-373-1777</td><td><a href="mailto:SenKDaley@senate.michigan.gov">SenKDaley@senate.michigan.gov</a></td></tr>
            <tr><td>John N Damoose</td><td>Suite 4300, Binsfeld Office Building</td><td>(517)-373-2413</td><td><a href="mailto:SenJDamoose@senate.michigan.gov">SenJDamoose@senate.michigan.gov</a></td></tr>
            <tr><td>Erika Geiss</td><td>Suite 5500, Binsfeld Office Building</td><td>(517)-373-7800</td><td><a href="mailto:SenEGeiss@senate.michigan.gov">SenEGeiss@senate.michigan.gov</a></td></tr>
            <tr><td>Chedrick Greene</td><td>Suite 5400, Binsfeld Office Building</td><td>(517)-373-1725</td><td><a href="mailto:SenCGreene@senate.michigan.gov">SenCGreene@senate.michigan.gov</a></td></tr>
            <tr><td>Roger Hauck</td><td>Suite 3300, Binsfeld Office Building</td><td>(517)-373-1760</td><td><a href="mailto:SenRHauck@senate.michigan.gov">SenRHauck@senate.michigan.gov</a></td></tr>
            <tr><td>Kevin Hertel</td><td>Suite 7600, Binsfeld Office Building</td><td>(517)-373-7315</td><td><a href="mailto:SenKHertel@senate.michigan.gov">SenKHertel@senate.michigan.gov</a></td></tr>
            <tr><td>Michele Hoitenga</td><td>Suite 3400, Binsfeld Office Building</td><td>(517)-373-7946</td><td><a href="mailto:SenMHoitenga@senate.michigan.gov">SenMHoitenga@senate.michigan.gov</a></td></tr>
            <tr><td>Mark E Huizenga</td><td>Suite 7200, Binsfeld Office Building</td><td>(517)-373-0797</td><td><a href="mailto:SenMHuizenga@senate.michigan.gov">SenMHuizenga@senate.michigan.gov</a></td></tr>
            <tr><td>Jeff Irwin</td><td>Suite 5100, Binsfeld Office Building</td><td>(517)-373-2406</td><td><a href="mailto:SenJIrwin@senate.michigan.gov">SenJIrwin@senate.michigan.gov</a></td></tr>
            <tr><td>Ruth A Johnson</td><td>Suite 7300, Binsfeld Office Building</td><td>(517)-373-1636</td><td><a href="mailto:SenRJohnson@senate.michigan.gov">SenRJohnson@senate.michigan.gov</a></td></tr>
            <tr><td>Veronica Klinefelt</td><td>Suite 6600, Binsfeld Office Building</td><td>(517)-373-7670</td><td><a href="mailto:SenVKlinefelt@senate.michigan.gov">SenVKlinefelt@senate.michigan.gov</a></td></tr>
            <tr><td>Dan Lauwers</td><td>S-9, Capitol Building</td><td>(517)-373-7708</td><td><a href="mailto:SenDLauwers@senate.michigan.gov">SenDLauwers@senate.michigan.gov</a></td></tr>
            <tr><td>Jonathan Lindsey</td><td>Suite 3500, Binsfeld Office Building</td><td>(517)-373-3543</td><td><a href="mailto:SenJLindsey@senate.michigan.gov">SenJLindsey@senate.michigan.gov</a></td></tr>
            <tr><td>Edward W McBroom</td><td>Suite 6200, Binsfeld Office Building</td><td>(517)-373-7840</td><td><a href="mailto:SenEMcBroom@senate.michigan.gov">SenEMcBroom@senate.michigan.gov</a></td></tr>
            <tr><td>Sean McCann</td><td>Suite 7100, Binsfeld Office Building</td><td>(517)-373-5100</td><td><a href="mailto:SenSMcCann@senate.michigan.gov">SenSMcCann@senate.michigan.gov</a></td></tr>
            <tr><td>Mallory McMorrow</td><td>Suite 6100, Binsfeld Office Building</td><td>(517)-373-2523</td><td><a href="mailto:SenMMcMorrow@senate.michigan.gov">SenMMcMorrow@senate.michigan.gov</a></td></tr>
            <tr><td>Jeremy Moss</td><td>S-132, Capitol Building</td><td>(517)-373-7888</td><td><a href="mailto:SenJMoss@senate.michigan.gov">SenJMoss@senate.michigan.gov</a></td></tr>
            <tr><td>Aric Nesbitt</td><td>S-105, Capitol Building</td><td>(517)-373-0793</td><td><a href="mailto:SenANesbitt@senate.michigan.gov">SenANesbitt@senate.michigan.gov</a></td></tr>
            <tr><td>Rick Outman</td><td>Suite 4400, Binsfeld Office Building</td><td>(517)-373-3760</td><td><a href="mailto:SenROutman@senate.michigan.gov">SenROutman@senate.michigan.gov</a></td></tr>
            <tr><td>Dayna Polehanki</td><td>S-310, Capitol Building</td><td>(517)-373-7350</td><td><a href="mailto:SenDPolehanki@senate.michigan.gov">SenDPolehanki@senate.michigan.gov</a></td></tr>
            <tr><td>Jim Runestad</td><td>Suite 7500, Binsfeld Office Building</td><td>(517)-373-1758</td><td><a href="mailto:SenJRunestad@senate.michigan.gov">SenJRunestad@senate.michigan.gov</a></td></tr>
            <tr><td>Sylvia A Santana</td><td>Suite 5600, Binsfeld Office Building</td><td>(517)-373-0990</td><td><a href="mailto:SenSSantana@senate.michigan.gov">SenSSantana@senate.michigan.gov</a></td></tr>
            <tr><td>Sue Shink</td><td>Suite 4200, Binsfeld Office Building</td><td>(517)-373-2426</td><td><a href="mailto:SenSShink@senate.michigan.gov">SenSShink@senate.michigan.gov</a></td></tr>
            <tr><td>Sam Singh</td><td>S-8, Capitol Building</td><td>(517)-373-3447</td><td><a href="mailto:SenSSingh@senate.michigan.gov">SenSSingh@senate.michigan.gov</a></td></tr>
            <tr><td>Lana Theis</td><td>Suite 7400, Binsfeld Office Building</td><td>(517)-373-2420</td><td><a href="mailto:SenLTheis@senate.michigan.gov">SenLTheis@senate.michigan.gov</a></td></tr>
            <tr><td>Roger Victory</td><td>Suite 6400, Binsfeld Office Building</td><td>(517)-373-6920</td><td><a href="mailto:SenRVictory@senate.michigan.gov">SenRVictory@senate.michigan.gov</a></td></tr>
            <tr><td>Michael Webber</td><td>Suite 3200, Binsfeld Office Building</td><td>(517)-373-0994</td><td><a href="mailto:SenMWebber@senate.michigan.gov">SenMWebber@senate.michigan.gov</a></td></tr>
            <tr><td>Paul Wojno</td><td>Suite 6300, Binsfeld Office Building</td><td>(517)-373-8360</td><td><a href="mailto:SenPWojno@senate.michigan.gov">SenPWojno@senate.michigan.gov</a></td></tr>
            </tbody>
        </table>
    </div>
    <script>
        // Hide the rows that don't contain the filter text
        document.getElementById('myInput').addEventListener('input', function () {
            const text = this.value.toLowerCase();
            for (const row of document.querySelectorAll('#myTable tr')) {
                row.hidden = !row.textContent.toLowerCase().includes(text);
            }
        });
    </script>

    <h2>Video</h2>
    <iframe class="video" src="https://www.youtube.com/embed/ok-plXXHlWw" title="YouTube video player"
            loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
</main>

<?php include __DIR__ . '/../footer.php'; ?>
