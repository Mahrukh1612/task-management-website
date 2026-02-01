<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <nav>
            <ul>
                <li><a href="#main">Home</a></li>
                <li><a href="#features">Features</a></li>
                <li><a href="#reviews">Testinomilas</a></li>
                <li><a href="#pricing">Pricing</a></li>
                <li><a href="#CTA">Call-To-Action</a></li>
            </ul>
        </nav>
        <section class="main" id="main" >
            <div>
                <h1>TaskFlow</h1>
                <h2>Streamline Your Productivity!</h2>
                <div id="getStartedBtn">

                    <button class="btn">Get Started</button>
                </div>
            </div>
        </section>
    </div>
    <section class="features" id="features">
        <h2>Features That Matter</h2>
        <div>

            <div class="first">
                <img src="/img/task management.jpg" alt="">
                <h4>Smart Task Management</h4>
                <p>Organize and prioritize tasks with ease.</p>
            </div>
            <div class="second">
                <img src="/img/notify me.jpg" alt="">
                <h4>Real-time Notifications</h4>
                <p>Stay updated with real-time notifications.</p>
            </div>
            <div class="third">
                <img src="/img/protection.png" alt="">
                <h4>Security Features</h4>
                <p>Protect your data with enterprise-grade security.</p>
            </div>
        </div>
        <div>

            <div class="first">
                <img src="/img/priority.jpg" alt="">
                <h4>Task Prioritization</h4>
                <p>Prioritize tasks based on urgency and importance.</p>
            </div>
            <div class="second">
                <img src="/img/customization.png" alt="">
                <h4>Customizable Dashboards</h4>
                <p>Create and edit lists to suit your needs.</p>
            </div>
            <div class="third">
                <img src="/img/workspace.png" alt="">
                <h4>Collaborative Workspace</h4>
                <p>Indlerteam members to work together.</p>
            </div>
        </div>
    </section>

    <section class="reviews" id="reviews">
        <h1>What Our Users Say</h1>
        <h4>Real Results, from real Engineers</h4>
        <div>
            <div class="para">
                <p class="p4">"This tool has revolutionized our team's productivity. It's a game-changer."</p>
                <h6>John Doe, CEO</h6>
            </div>
            <div class="para">
                <p class="p1">"TaskFlow has revolutionized the way I stay organize. highly recommended"</p>
                <h6>Alice johnson</h6>
            </div>
            <div class="para">
                <p class="p2">"A must-have app for anyone overwhelmed by their tasks"</p>
                <h6>John Smith</h6>
            </div>
            <div class="para">
                <p class="p3">"I love the Collaborative features of TaskFlow.."</p>
                <h6>Emily Davis</h6>
            </div>
            <div class="para">
                <p class="p5">"The intuitive interface makes it easy to get started and see results quickly."</p>
                <h6>Jane Smith, HR</h6>
            </div>
        </div>
    </section>
    <section class="pricing" id="pricing">
        <h1>Affordable & Transparent Pricing</h1>
        <h4>Start free, Upgrade when your team is ready</h4>
        <div>

            <div class="free">
                <h2>Free</h2>
                <p>Basic features for individuals</p>
                $0/month
            <button onclick="openForm('Free')">Get Started</button>
            </div>
            <div class="pro">
                <h2>Pro</h2>
                <p>Advanced features for professionals</p>
                $9/month
              <button onclick="openForm('Pro')">Get Pro</button>
            </div>
            <div class="team">
                <h2>Teams</h2>
                <p>Full capabilities for teams</p>
                $49/month
           <button onclick="openForm('Teams')">Get Teams</button>
            </div>
            
        </div>
    </section>
 <div id="pricingForm" class="form-popup">
    <form id="form" class="form-container" method="POST" action="save_subscription.php">
        <h2 id="planTitle">Subscribe</h2>

        <input type="hidden" name="plan" id="selectedPlan">

        <label><b>Name</b></label>
        <input type="text" name="username" placeholder="Enter your name" required>

        <label><b>Card Number</b></label>
        <input type="text" placeholder="Practice only" required>

        <label><b>Card Front Image</b></label>
        <input type="file" accept="image/*" required>

        <label><b>Card Back Image</b></label>
        <input type="file" accept="image/*" required>

        <button type="submit" class="btn">Submit</button>
        <button type="button" class="btn cancel" onclick="closeForm()">Close</button>
    </form>
</div>


    <section class="CTA" id="CTA">
        <div>
            <h4>Start Managing Your Tasks</h4>
            <p>Discover the Power of TaskFlow</p>
            <h6> No credit card required</h6>
            <div  id="getStartedtodayBtn" class="btn">

                <button>Get Started Today</button>
            </div>

        </div>
    </section>
    <footer>
        <p class="p1">Contact Us: support@TaskFlow.app</p>
        <div class="images">
            <img class="img1" src="/img/logos/2048px-Facebook_f_logo_(2021).svg.png" width="34px " height="34px" alt="">
            <img class="img2" src="/img/logos/7d44d55ead7dda48bd95632d92fb259d.jpg" height="34px" width="34px" alt="">
            <img class="img3"
                src="/img/logos/social-media-whatsapp-3d-icon-render-with-transparent-background-whatsapp-3d-icon-illustration_740533-179.jpg"
                width="34px " height="34px" alt="">
            <img class="img4" src="/img/logos/linkedin-logo-linkedin-symbol-linkedin-icon-free-free-vector.jpg"
                width="34px " height="34px" alt="">
        </div>
        <p class="p2">&Copyright &copy; -2025 TaskFlow - All rights reserved</p>
    </footer>
    <script src="index.js">

    </script>
</body>


</html>