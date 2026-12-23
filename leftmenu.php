<?php /* Fills itself in from the page: every <h2>, plus anything with a data-section="Name" */ ?>
<nav id="left-menu" class="left-menu" aria-label="On this page">
    <h2>On This Page</h2>
    <ul id="section-menu">
        <li class="top-link"><a href="#">&uarr; Top</a></li>
    </ul>
</nav>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const menu = document.getElementById('section-menu');
        document.querySelectorAll('main h2, main [data-section]').forEach(function (section, i) {
            if (!section.id) {
                section.id = 'section-' + (i + 1);
            }
            const link = document.createElement('a');
            link.href = '#' + section.id;
            link.textContent = section.dataset.section || section.textContent;
            const item = document.createElement('li');
            item.appendChild(link);
            menu.appendChild(item);
        });
        // Lets a shared link such as page.php#section-2 open at that section
        const target = document.getElementById(location.hash.slice(1));
        if (target) {
            target.scrollIntoView();
        }
    });
</script>
