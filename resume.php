<?php
$title = 'Resume - Shane E Sharbo';
include __DIR__ . '/header.php';
include __DIR__ . '/leftmenu.php';
?>

<main class="resume">
    <div class="resume-sheet">
        <div class="resume-top">
            <div>
                <h1>Shane E Sharbo</h1>
                <p>Computer Science Student</p>
            </div>
            <p class="resume-download"><a href="/Shane-E-Sharbo-Resume.pdf?v=<?php echo filemtime(__DIR__ . '/Shane-E-Sharbo-Resume.pdf'); ?>" download>Download PDF</a></p>
        </div>

        <div class="resume-main">
            <section>
                <h2>Profile</h2>
                <p>Computer Science student seeking a first dedicated IT role. I bring 3+ years of hands-on hardware support for registers, printers, PCs and scanners in a high-volume retail store, and I currently troubleshoot networked equipment in an industrial facility. Comfortable with Windows, Microsoft 365, and PC builds and reimaging, with retail leadership and staff training experience.</p>
            </section>

            <section>
                <h2>Experience</h2>

                <div class="resume-job">
                    <h3>Greenhouse Assistant</h3>
                    <p class="resume-dates">May 2025 &ndash; Present</p>
                    <p class="resume-place">Cloud Farms LLC, Detroit, MI</p>
                    <ul>
                        <li>Troubleshoot and repair networked equipment, IoT devices and cameras in an industrial grow facility</li>
                        <li>Installed a new grow-room lighting system: wired, networked and programmed the lighting controllers</li>
                        <li>Handle crop care, shipping, receiving and logistics coordination</li>
                    </ul>
                </div>

                <div class="resume-job">
                    <h3>Remodeling Crew Member</h3>
                    <p class="resume-dates">Oct 2024 &ndash; May 2025</p>
                    <p class="resume-place">DConstruct LLC, Taylor, MI</p>
                    <ul>
                        <li>Performed demolition, surface prep, and basic electrical and plumbing installations</li>
                    </ul>
                </div>

                <div class="resume-job">
                    <h3>Service Crew Member</h3>
                    <p class="resume-dates">Sep 2023 &ndash; Oct 2024</p>
                    <p class="resume-place">Discount Tire, Taylor, MI</p>
                    <ul>
                        <li>Serviced vehicles to safety standards, managed parts inventory, and explained service needs to customers</li>
                    </ul>
                </div>

                <div class="resume-job">
                    <h3>Front End Manager</h3>
                    <p class="resume-dates">Apr 2020 &ndash; Aug 2023</p>
                    <p class="resume-place">Menards, Taylor, MI</p>
                    <ul>
                        <li>First-line tech support for store systems: fixed hardware issues on registers, receipt printers, PCs and scanners, and escalated software and network issues to corporate IT by ticket</li>
                        <li>Trained new team members using company training materials</li>
                        <li>Managed cashier, service desk, courtesy patrol and loss prevention teams and their schedules</li>
                        <li>Oversaw accounts payable/receivable, sales and returns for policy compliance</li>
                    </ul>
                </div>

                <div class="resume-job">
                    <h3>Cash Office Accountant</h3>
                    <p class="resume-dates">Jun 2018 &ndash; May 2021</p>
                    <p class="resume-place">The Henry Ford, Dearborn, MI</p>
                    <ul>
                        <li>Processed accounts payable in a Microsoft Access database and verified receivables</li>
                        <li>Prepared and balanced registers for daily point-of-sale transactions</li>
                    </ul>
                </div>
            </section>

            <section>
                <h2>Projects &amp; Home Lab</h2>
                <ul>
                    <li>Built a home server from new and used parts, running Ubuntu Linux</li>
                    <li>Host file sharing and a personal PHP website, with firewall and router rules for secure remote access</li>
                    <li>Practiced in virtual labs: pfSense, Wireshark, Nessus and Cisco Packet Tracer (VLANs, DHCP, routing)</li>
                    <li>Regularly troubleshoot, repair and set up PCs for friends and family</li>
                </ul>
            </section>
        </div>

        <aside class="resume-side">
            <section>
                <h2>Contact</h2>
                <ul class="resume-contact">
                    <li><a href="mailto:shanesharbo@gmail.com">shanesharbo@gmail.com</a></li>
                    <li><a href="https://github.com/nanobanano27">github.com/nanobanano27</a></li>
                    <li><a href="https://www.linkedin.com/in/shane-sharbo-254944164">linkedin.com/in/<wbr><span>shane-sharbo-254944164</span></a></li>
                    <li>Trenton, MI</li>
                </ul>
            </section>

            <section>
                <h2>Skills</h2>
                <div class="resume-skills">
                    <div>
                        <h3>Desktop Support</h3>
                        <ul>
                            <li>Windows installation, configuration and troubleshooting</li>
                            <li>Microsoft 365 and Outlook</li>
                            <li>PC builds, upgrades and reimaging</li>
                            <li>Printers, scanners and peripherals</li>
                            <li>POS registers and receipt printers</li>
                        </ul>
                    </div>
                    <div>
                        <h3>Web &amp; Programming</h3>
                        <ul>
                            <li>HTML, CSS and JavaScript</li>
                            <li>PHP, Python and SQL</li>
                            <li>Mobile-friendly layouts</li>
                            <li>Git and GitHub</li>
                            <li>AI-assisted coding</li>
                        </ul>
                    </div>
                    <div>
                        <h3>Networking &amp; Security</h3>
                        <ul>
                            <li>VLANs, DHCP and routing</li>
                            <li>Firewall rules</li>
                            <li>pfSense, Wireshark and Nessus</li>
                            <li>Virtual machines</li>
                            <li>Linux (Ubuntu and Arch)</li>
                            <li>Apache web server</li>
                            <li>SSH, Tailscale, Cloudflare</li>
                        </ul>
                    </div>
                    <div>
                        <h3>Other</h3>
                        <ul>
                            <li>Staff training and onboarding</li>
                            <li>Scheduling and inventory</li>
                            <li>Accounts payable/receivable</li>
                            <li>Data entry</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section>
                <h2>Education</h2>
                <div class="resume-job">
                    <h3>Associate in Science: Computer Science</h3>
                    <p class="resume-dates">Winter 2025 &ndash; Present</p>
                    <p class="resume-place">Henry Ford College, Dearborn, MI</p>
                    <p>Coursework: Database Development (SQL), Web Development, Networking (CCNA-level), Security+, Python</p>
                </div>
            </section>
        </aside>
    </div>
</main>

<?php include __DIR__ . '/footer.php'; ?>
