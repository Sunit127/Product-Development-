// Smooth Scrolling
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Navbar scroll effect
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Active navigation link
const sections = document.querySelectorAll('section[id]');
const navLinks = document.querySelectorAll('.nav-link');

window.addEventListener('scroll', () => {
    let current = '';
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;
        if (scrollY >= (sectionTop - 200)) {
            current = section.getAttribute('id');
        }
    });

    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === `#${current}`) {
            link.classList.add('active');
        }
    });
});

// Mobile menu toggle
const navToggle = document.getElementById('navToggle');
const navMenu = document.getElementById('navMenu');

navToggle.addEventListener('click', () => {
    navMenu.classList.toggle('active');
});

// Close mobile menu when clicking a link
navLinks.forEach(link => {
    link.addEventListener('click', () => {
        navMenu.classList.remove('active');
    });
});

// Enhanced Intersection Observer for animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
        }
    });
}, observerOptions);

// Observe all animated elements including contact form
const animateElements = document.querySelectorAll(
    '.solution-card, .case-study-card, .testimonial-card, .article-card, ' +
    '.event-card, .gallery-item, .contact-info-item, .contact-form, .section-header'
);

animateElements.forEach(el => {
    observer.observe(el);
});

// *** ADDED: Fallback to ensure contact form is always visible ***
window.addEventListener('load', () => {
    setTimeout(() => {
        const contactForm = document.querySelector('.contact-form');
        const contactInfoItems = document.querySelectorAll('.contact-info-item');
        const sectionHeaders = document.querySelectorAll('.section-header');
        
        // Force contact form to be visible
        if (contactForm) {
            contactForm.classList.add('visible');
            contactForm.style.opacity = '1';
            contactForm.style.transform = 'translateY(0)';
        }
        
        // Force contact info items to be visible
        contactInfoItems.forEach(item => {
            item.classList.add('visible');
            item.style.opacity = '1';
            item.style.transform = 'translateX(0)';
        });

        // Force section headers to be visible
        sectionHeaders.forEach(header => {
            header.classList.add('visible');
            header.style.opacity = '1';
            header.style.transform = 'translateY(0)';
        });
    }, 100);
});

// Contact Form Handling
const contactForm = document.getElementById('contactForm');
const formMessage = document.getElementById('formMessage');

contactForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    
    // Get form data
    const formData = new FormData(contactForm);
    
    // Show loading state
    const submitBtn = contactForm.querySelector('.btn-submit');
    const btnText = submitBtn.querySelector('.btn-text');
    const btnLoading = submitBtn.querySelector('.btn-loading');
    
    btnText.style.display = 'none';
    btnLoading.style.display = 'inline';
    submitBtn.disabled = true;
    
    try {
        // Send data to PHP backend
        const response = await fetch('submit-contact.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Show success message
            formMessage.textContent = result.message;
            formMessage.className = 'form-message success';
            formMessage.style.display = 'block';
            contactForm.reset();
        } else {
            // Show error message
            formMessage.textContent = result.message;
            formMessage.className = 'form-message error';
            formMessage.style.display = 'block';
        }
    } catch (error) {
        // Show error message
        formMessage.textContent = 'An error occurred. Please try again later.';
        formMessage.className = 'form-message error';
        formMessage.style.display = 'block';
    } finally {
        // Reset button state
        btnText.style.display = 'inline';
        btnLoading.style.display = 'none';
        submitBtn.disabled = false;
        
        // Hide message after 5 seconds
        setTimeout(() => {
            formMessage.style.display = 'none';
        }, 5000);
    }
});

// Enhanced hover effect for stat numbers
const statNumbers = document.querySelectorAll('.stat-number');
statNumbers.forEach(stat => {
    stat.addEventListener('mouseenter', () => {
        stat.style.transform = 'scale(1.2)';
        stat.style.transition = 'transform 0.3s ease';
    });
    
    stat.addEventListener('mouseleave', () => {
        stat.style.transform = 'scale(1)';
    });
});

// Enhanced Gallery lightbox effect
const galleryItems = document.querySelectorAll('.gallery-item');
galleryItems.forEach(item => {
    item.addEventListener('click', () => {
        const img = item.querySelector('img');
        const lightbox = document.createElement('div');
        lightbox.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            cursor: pointer;
            animation: fadeIn 0.3s ease;
        `;
        
        const lightboxImg = document.createElement('img');
        lightboxImg.src = img.src;
        lightboxImg.style.cssText = `
            max-width: 90%;
            max-height: 90%;
            border-radius: 10px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            animation: fadeInScale 0.4s ease;
        `;
        
        lightbox.appendChild(lightboxImg);
        document.body.appendChild(lightbox);
        
        lightbox.addEventListener('click', () => {
            lightbox.style.opacity = '0';
            setTimeout(() => lightbox.remove(), 300);
        });
    });
});

// Parallax effect for hero section
window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const hero = document.querySelector('.hero');
    if (hero) {
        hero.style.transform = `translateY(${scrolled * 0.5}px)`;
    }
});

// Animate elements on scroll with stagger effect
const animateOnScroll = () => {
    const elements = document.querySelectorAll('.solution-card, .case-study-card, .testimonial-card, .article-card, .event-card');
    
    elements.forEach((element, index) => {
        const elementTop = element.getBoundingClientRect().top;
        const elementBottom = element.getBoundingClientRect().bottom;
        
        if (elementTop < window.innerHeight && elementBottom > 0) {
            setTimeout(() => {
                element.style.transitionDelay = `${index * 0.1}s`;
            }, 0);
        }
    });
};

window.addEventListener('scroll', animateOnScroll);
window.addEventListener('load', animateOnScroll);

// Content Modal Functions
const modalContent = {
    solutions: {
        'virtual-assistant': {
            title: 'AI-Powered Virtual Assistant',
            icon: 'robot',
            content: `
                <h3>Transform Customer Support with Intelligent AI</h3>
                <p>Our AI-powered virtual assistant revolutionizes how businesses interact with customers and employees. Built on advanced natural language processing and machine learning algorithms, our solution understands context, learns from interactions, and provides human-like responses.</p>
                
                <div class="modal-highlight">
                    <strong>Key Capabilities:</strong>
                    <ul>
                        <li>24/7 automated customer support across multiple channels</li>
                        <li>Natural language understanding in 50+ languages</li>
                        <li>Seamless handoff to human agents when needed</li>
                        <li>Integration with CRM, ticketing, and knowledge bases</li>
                        <li>Continuous learning from every interaction</li>
                    </ul>
                </div>

                <h3>Real Business Impact</h3>
                <div class="modal-stats">
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">85%</span>
                        <span class="modal-stat-label">Query Resolution</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">60%</span>
                        <span class="modal-stat-label">Cost Reduction</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">3x</span>
                        <span class="modal-stat-label">Faster Response</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">95%</span>
                        <span class="modal-stat-label">Customer Satisfaction</span>
                    </div>
                </div>

                <h3>Industries We Serve</h3>
                <p>Our virtual assistant adapts to various industries including retail, finance, healthcare, telecommunications, and more. Each deployment is customized to your specific business needs and compliance requirements.</p>

                <div class="modal-cta">
                    <p><strong>Ready to transform your customer experience?</strong></p>
                    <a href="#contact" class="modal-cta-btn" onclick="closeContentModal()">Get Started Today</a>
                </div>
            `
        },
        'prototyping': {
            title: 'Rapid Prototyping Solutions',
            icon: 'laptop-code',
            content: `
                <h3>From Concept to Reality in Record Time</h3>
                <p>Our rapid prototyping service leverages AI-powered design tools and automated development frameworks to bring your ideas to life faster than traditional methods. We transform concepts into functional prototypes in days, not months.</p>
                
                <div class="modal-highlight">
                    <strong>Our Approach:</strong>
                    <ul>
                        <li>AI-assisted UI/UX design generation</li>
                        <li>Automated code generation and optimization</li>
                        <li>Real-time collaboration and feedback integration</li>
                        <li>Cloud-based development environment</li>
                        <li>Instant deployment and testing</li>
                    </ul>
                </div>

                <h3>Prototyping Process</h3>
                <ol>
                    <li><strong>Discovery:</strong> We analyze your requirements and goals</li>
                    <li><strong>Design:</strong> AI generates multiple design options</li>
                    <li><strong>Development:</strong> Rapid implementation with automated tools</li>
                    <li><strong>Testing:</strong> User testing and feedback integration</li>
                    <li><strong>Refinement:</strong> Quick iterations based on insights</li>
                </ol>

                <div class="modal-stats">
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">5 Days</span>
                        <span class="modal-stat-label">Avg. Prototype Time</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">70%</span>
                        <span class="modal-stat-label">Cost Savings</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">10x</span>
                        <span class="modal-stat-label">Faster Iterations</span>
                    </div>
                </div>

                <div class="modal-cta">
                    <p><strong>Have a product idea? Let's prototype it!</strong></p>
                    <a href="#contact" class="modal-cta-btn" onclick="closeContentModal()">Request a Prototype</a>
                </div>
            `
        },
        'analytics': {
            title: 'Digital Experience Analytics',
            icon: 'chart-line',
            content: `
                <h3>Understand and Optimize Every Interaction</h3>
                <p>Our analytics platform provides deep insights into digital employee experience, combining behavioral analytics, sentiment analysis, and predictive modeling to help you make data-driven decisions.</p>
                
                <div class="modal-highlight">
                    <strong>Analytics Features:</strong>
                    <ul>
                        <li>Real-time user behavior tracking and analysis</li>
                        <li>AI-powered sentiment analysis of user feedback</li>
                        <li>Predictive analytics for churn and engagement</li>
                        <li>Customizable dashboards and reports</li>
                        <li>Integration with popular business intelligence tools</li>
                    </ul>
                </div>

                <h3>Key Metrics We Track</h3>
                <p>Our platform monitors employee satisfaction scores, productivity metrics, engagement rates, task completion times, system performance indicators, and more. Every metric is contextualized and actionable.</p>

                <div class="modal-stats">
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">100+</span>
                        <span class="modal-stat-label">Tracked Metrics</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">Real-time</span>
                        <span class="modal-stat-label">Data Processing</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">AI-Powered</span>
                        <span class="modal-stat-label">Insights</span>
                    </div>
                </div>

                <div class="modal-cta">
                    <p><strong>Turn data into actionable insights</strong></p>
                    <a href="#contact" class="modal-cta-btn" onclick="closeContentModal()">Schedule a Demo</a>
                </div>
            `
        },
        'automation': {
            title: 'Process Automation',
            icon: 'cogs',
            content: `
                <h3>Automate Workflows, Amplify Productivity</h3>
                <p>Our intelligent process automation solution uses machine learning to identify, automate, and optimize repetitive tasks and complex workflows, freeing your team to focus on high-value activities.</p>
                
                <div class="modal-highlight">
                    <strong>Automation Capabilities:</strong>
                    <ul>
                        <li>Robotic Process Automation (RPA) for repetitive tasks</li>
                        <li>Intelligent document processing and data extraction</li>
                        <li>Workflow orchestration across multiple systems</li>
                        <li>Exception handling with smart escalation</li>
                        <li>Continuous process optimization through ML</li>
                    </ul>
                </div>

                <h3>Common Use Cases</h3>
                <ul>
                    <li>Automated invoice processing and approval workflows</li>
                    <li>Employee onboarding and offboarding</li>
                    <li>Customer data synchronization across platforms</li>
                    <li>Report generation and distribution</li>
                    <li>Compliance monitoring and reporting</li>
                </ul>

                <div class="modal-stats">
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">80%</span>
                        <span class="modal-stat-label">Time Saved</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">99.9%</span>
                        <span class="modal-stat-label">Accuracy</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">24/7</span>
                        <span class="modal-stat-label">Operation</span>
                    </div>
                </div>

                <div class="modal-cta">
                    <p><strong>Automate your processes today</strong></p>
                    <a href="#contact" class="modal-cta-btn" onclick="closeContentModal()">Start Automation</a>
                </div>
            `
        },
        'integration': {
            title: 'Secure Integration',
            icon: 'shield-alt',
            content: `
                <h3>Enterprise-Grade Security Meets Seamless Integration</h3>
                <p>Our integration platform ensures your AI solutions work harmoniously with existing systems while maintaining the highest security standards. We handle the complexity so you can focus on results.</p>
                
                <div class="modal-highlight">
                    <strong>Security Features:</strong>
                    <ul>
                        <li>End-to-end encryption for all data transfers</li>
                        <li>SOC 2 Type II and ISO 27001 certified</li>
                        <li>Role-based access control (RBAC)</li>
                        <li>Multi-factor authentication (MFA)</li>
                        <li>Regular security audits and penetration testing</li>
                        <li>GDPR and industry-specific compliance</li>
                    </ul>
                </div>

                <h3>Integration Capabilities</h3>
                <p>We integrate with 200+ enterprise applications including Salesforce, SAP, Microsoft Dynamics, Oracle, ServiceNow, and custom legacy systems. Our API-first approach ensures flexibility and scalability.</p>

                <div class="modal-stats">
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">200+</span>
                        <span class="modal-stat-label">Pre-built Connectors</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">99.99%</span>
                        <span class="modal-stat-label">Uptime SLA</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">Zero</span>
                        <span class="modal-stat-label">Security Breaches</span>
                    </div>
                </div>

                <div class="modal-cta">
                    <p><strong>Secure your AI infrastructure</strong></p>
                    <a href="#contact" class="modal-cta-btn" onclick="closeContentModal()">Learn More</a>
                </div>
            `
        },
        'engagement': {
            title: 'Employee Engagement',
            icon: 'users',
            content: `
                <h3>Foster a Thriving Workplace Culture</h3>
                <p>Our employee engagement platform uses AI to understand, predict, and improve employee satisfaction and productivity. Create a workplace where people love to work.</p>
                
                <div class="modal-highlight">
                    <strong>Engagement Tools:</strong>
                    <ul>
                        <li>Pulse surveys with AI-powered sentiment analysis</li>
                        <li>Personalized recognition and rewards system</li>
                        <li>Career development path recommendations</li>
                        <li>Team collaboration and communication tools</li>
                        <li>Predictive analytics for retention risk</li>
                        <li>Anonymous feedback and suggestion channels</li>
                    </ul>
                </div>

                <h3>Measurable Outcomes</h3>
                <p>Organizations using our platform see significant improvements in employee retention, productivity, and overall satisfaction. Our AI identifies early warning signs and suggests targeted interventions.</p>

                <div class="modal-stats">
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">35%</span>
                        <span class="modal-stat-label">Higher Retention</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">28%</span>
                        <span class="modal-stat-label">Productivity Boost</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">92%</span>
                        <span class="modal-stat-label">Satisfaction Score</span>
                    </div>
                </div>

                <div class="modal-cta">
                    <p><strong>Build an engaged workforce</strong></p>
                    <a href="#contact" class="modal-cta-btn" onclick="closeContentModal()">Get Started</a>
                </div>
            `
        }
    },
    caseStudies: {
        'manufacturing': {
            title: 'Global Manufacturing Corp Case Study',
            icon: 'industry',
            content: `
                <h3>Transforming Production with Predictive AI</h3>
                <p><strong>Industry:</strong> Manufacturing | <strong>Company Size:</strong> 5,000+ employees | <strong>Location:</strong> Global</p>
                
                <div class="modal-highlight">
                    <strong>The Challenge:</strong><br>
                    Global Manufacturing Corp faced frequent unplanned equipment downtime, resulting in production delays, increased maintenance costs, and missed delivery deadlines. Traditional reactive maintenance was insufficient for their complex operations.
                </div>

                <h3>Our Solution</h3>
                <p>We implemented an AI-powered predictive maintenance system that monitors equipment in real-time, analyzing thousands of data points to predict failures before they occur.</p>

                <ul>
                    <li>IoT sensors deployed across 200+ production machines</li>
                    <li>Machine learning models trained on 5 years of historical data</li>
                    <li>Real-time alerting system integrated with maintenance schedules</li>
                    <li>Mobile app for maintenance team with AR-guided repairs</li>
                </ul>

                <h3>Results Achieved</h3>
                <div class="modal-stats">
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">45%</span>
                        <span class="modal-stat-label">Downtime Reduced</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">$2M</span>
                        <span class="modal-stat-label">Annual Savings</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">87%</span>
                        <span class="modal-stat-label">Failure Prediction</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">30%</span>
                        <span class="modal-stat-label">Maintenance Cost ↓</span>
                    </div>
                </div>

                <h3>Client Testimonial</h3>
                <p><em>"AI-Solutions transformed our operations. We've gone from reactive fire-fighting to proactive maintenance. The ROI exceeded our expectations within 6 months."</em></p>
                <p><strong>- Director of Operations, Global Manufacturing Corp</strong></p>

                <div class="modal-cta">
                    <p><strong>Transform your operations too</strong></p>
                    <a href="#contact" class="modal-cta-btn" onclick="closeContentModal()">Start Your Project</a>
                </div>
            `
        },
        'finance': {
            title: 'Premier Financial Services Case Study',
            icon: 'chart-line',
            content: `
                <h3>Revolutionizing Customer Support with AI</h3>
                <p><strong>Industry:</strong> Financial Services | <strong>Company Size:</strong> 10,000+ employees | <strong>Location:</strong> United States</p>
                
                <div class="modal-highlight">
                    <strong>The Challenge:</strong><br>
                    Premier Financial Services struggled with high call volumes, long wait times, and increasing customer service costs. Their human agents were overwhelmed with routine inquiries, leaving little time for complex issues.
                </div>

                <h3>Our Solution</h3>
                <p>We deployed an intelligent virtual assistant capable of handling 80% of routine customer inquiries across chat, email, and phone channels.</p>

                <ul>
                    <li>Natural language processing for understanding financial queries</li>
                    <li>Integration with customer account systems for personalized responses</li>
                    <li>Secure authentication and compliance with financial regulations</li>
                    <li>Seamless handoff to human agents for complex issues</li>
                    <li>Continuous learning from customer interactions</li>
                </ul>

                <h3>Results Achieved</h3>
                <div class="modal-stats">
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">80%</span>
                        <span class="modal-stat-label">Automation Rate</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">3 min</span>
                        <span class="modal-stat-label">Avg Response Time</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">94%</span>
                        <span class="modal-stat-label">Customer Satisfaction</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">$3.5M</span>
                        <span class="modal-stat-label">Annual Savings</span>
                    </div>
                </div>

                <h3>Impact on Business</h3>
                <p>Beyond cost savings, the AI assistant enabled human agents to focus on high-value interactions, leading to increased job satisfaction and better outcomes for complex cases.</p>

                <div class="modal-cta">
                    <p><strong>Automate your customer support</strong></p>
                    <a href="#contact" class="modal-cta-btn" onclick="closeContentModal()">Get Started</a>
                </div>
            `
        },
        'healthcare': {
            title: 'HealthTech Innovations Case Study',
            icon: 'heartbeat',
            content: `
                <h3>Streamlining Patient Onboarding with AI</h3>
                <p><strong>Industry:</strong> Healthcare Technology | <strong>Company Size:</strong> 2,000+ employees | <strong>Location:</strong> Europe</p>
                
                <div class="modal-highlight">
                    <strong>The Challenge:</strong><br>
                    HealthTech Innovations faced bottlenecks in patient onboarding due to manual form processing, data entry errors, and compliance verification. The process took 45 minutes per patient and required significant staff resources.
                </div>

                <h3>Our Solution</h3>
                <p>We implemented an intelligent form processing system that automates patient data capture, validates information, and ensures HIPAA compliance.</p>

                <ul>
                    <li>AI-powered OCR for document scanning and data extraction</li>
                    <li>Intelligent form validation and error checking</li>
                    <li>Automated insurance verification and eligibility checking</li>
                    <li>HIPAA-compliant data storage and encryption</li>
                    <li>Integration with Electronic Health Records (EHR) systems</li>
                </ul>

                <h3>Results Achieved</h3>
                <div class="modal-stats">
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">60%</span>
                        <span class="modal-stat-label">Time Saved</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">95%</span>
                        <span class="modal-stat-label">Accuracy Rate</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">18 min</span>
                        <span class="modal-stat-label">Processing Time</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">100%</span>
                        <span class="modal-stat-label">Compliance</span>
                    </div>
                </div>

                <h3>Patient Experience</h3>
                <p>Patients now complete onboarding faster with less paperwork. The system sends automatic reminders for missing information and provides real-time status updates.</p>

                <div class="modal-cta">
                    <p><strong>Modernize your patient onboarding</strong></p>
                    <a href="#contact" class="modal-cta-btn" onclick="closeContentModal()">Schedule Consultation</a>
                </div>
            `
        }
    },
    articles: {
        'ai-future': {
            title: 'The Future of AI in Employee Experience',
            icon: 'lightbulb',
            content: `
                <h3>How AI is Reshaping the Modern Workplace</h3>
                <p><em>Published: September 15, 2025 | Reading Time: 5 minutes</em></p>
                
                <p>Artificial Intelligence is no longer a futuristic concept—it's actively transforming how employees work, collaborate, and grow within organizations. As we look toward the future, several key trends are emerging that will define the next generation of digital employee experience.</p>

                <h3>1. Hyper-Personalized Work Experiences</h3>
                <p>AI systems are becoming sophisticated enough to understand individual work styles, preferences, and productivity patterns. Future workplace tools will adapt in real-time, suggesting optimal work schedules, automating routine tasks, and providing personalized learning recommendations.</p>

                <div class="modal-highlight">
                    <strong>Key Insight:</strong> Companies using AI-powered personalization report 40% higher employee satisfaction and 25% increase in productivity.
                </div>

                <h3>2. Predictive Wellness and Engagement</h3>
                <p>Advanced analytics can now predict employee burnout, disengagement, and turnover risk before they become critical. Organizations are using these insights to proactively support their teams through personalized wellness programs and timely interventions.</p>

                <h3>3. Augmented Collaboration</h3>
                <p>AI is breaking down barriers to collaboration by providing real-time translation, automatic meeting summaries, and intelligent task assignment. Virtual collaboration tools are becoming more intuitive, making remote and hybrid work seamless.</p>

                <h3>4. Continuous Learning and Development</h3>
                <p>AI-driven learning platforms analyze skill gaps and career aspirations to create personalized development paths. Employees receive just-in-time learning recommendations aligned with their projects and goals.</p>

                <h3>The Road Ahead</h3>
                <p>As AI continues to evolve, the focus is shifting from replacing human workers to augmenting their capabilities. The future workplace will be one where AI handles repetitive tasks, provides intelligent insights, and empowers employees to do their best work.</p>

                <p>Organizations that embrace these technologies early will gain a competitive advantage in attracting and retaining top talent while creating more fulfilling work experiences.</p>

                <div class="modal-cta">
                    <p><strong>Ready to transform your workplace?</strong></p>
                    <a href="#contact" class="modal-cta-btn" onclick="closeContentModal()">Contact Us</a>
                </div>
            `
        },
        'data-driven': {
            title: 'Data-Driven Decision Making with AI',
            icon: 'chart-bar',
            content: `
                <h3>Turning Data into Competitive Advantage</h3>
                <p><em>Published: September 10, 2025 | Reading Time: 7 minutes</em></p>
                
                <p>In today's business landscape, data is abundant but insights are scarce. AI-powered analytics bridges this gap, transforming raw data into actionable intelligence that drives strategic decisions.</p>

                <h3>The Evolution of Business Intelligence</h3>
                <p>Traditional BI tools provided historical reports—showing what happened. Modern AI analytics goes further, explaining why it happened, predicting what will happen next, and recommending what to do about it.</p>

                <div class="modal-highlight">
                    <strong>Statistics:</strong> Organizations using AI analytics make decisions 5x faster and see 60% improvement in decision accuracy compared to traditional methods.
                </div>

                <h3>Key Applications of AI in Decision Making</h3>

                <p><strong>1. Predictive Analytics</strong></p>
                <p>AI models analyze historical patterns to forecast future trends. From demand forecasting to risk assessment, predictive analytics helps businesses stay ahead of the curve.</p>

                <p><strong>2. Customer Behavior Analysis</strong></p>
                <p>Understanding customer preferences, predicting churn, and personalizing experiences are now powered by AI. Companies can anticipate customer needs before they're expressed.</p>

                <p><strong>3. Operational Optimization</strong></p>
                <p>AI identifies inefficiencies in processes, optimizes resource allocation, and suggests improvements. This leads to cost reduction and performance improvement across the organization.</p>

                <p><strong>4. Real-Time Decision Support</strong></p>
                <p>In fast-moving markets, AI provides real-time insights and recommendations, enabling leaders to make informed decisions quickly and confidently.</p>

                <h3>Building a Data-Driven Culture</h3>
                <p>Technology alone isn't enough. Organizations must foster a culture where decisions are based on data, not intuition alone. This requires:</p>

                <ul>
                    <li>Leadership buy-in and data literacy programs</li>
                    <li>Accessible, user-friendly analytics tools</li>
                    <li>Clear data governance and quality standards</li>
                    <li>Collaboration between data teams and business units</li>
                </ul>

                <h3>The Future is Now</h3>
                <p>Companies that leverage AI for decision-making are outperforming competitors, adapting faster to market changes, and creating more value for stakeholders. The question is no longer whether to adopt AI analytics, but how quickly you can implement it.</p>

                <div class="modal-cta">
                    <p><strong>Start your data-driven journey</strong></p>
                    <a href="#contact" class="modal-cta-btn" onclick="closeContentModal()">Explore Solutions</a>
                </div>
            `
        },
        'virtual-assistant-guide': {
            title: 'Implementing Virtual Assistants Successfully',
            icon: 'robot',
            content: `
                <h3>A Comprehensive Implementation Guide</h3>
                <p><em>Published: September 5, 2025 | Reading Time: 6 minutes</em></p>
                
                <p>Virtual assistants powered by AI are transforming enterprise operations, but successful implementation requires careful planning and execution. This guide shares best practices from dozens of successful deployments.</p>

                <h3>Phase 1: Strategy and Planning</h3>
                
                <p><strong>Define Clear Objectives</strong></p>
                <p>Start by identifying specific problems you want to solve. Are you aiming to reduce support costs, improve response times, or enhance employee productivity? Clear goals will guide your implementation strategy.</p>

                <div class="modal-highlight">
                    <strong>Pro Tip:</strong> Start with a narrow use case and expand gradually. Companies that pilot virtual assistants in one department before company-wide rollout see 80% higher success rates.
                </div>

                <p><strong>Choose the Right Use Cases</strong></p>
                <p>Not all tasks are suitable for automation. Focus on high-volume, repetitive inquiries with clear answers. Examples include password resets, policy questions, and status checks.</p>

                <h3>Phase 2: Design and Development</h3>
                
                <p><strong>Conversation Design</strong></p>
                <p>Create natural, helpful dialogue flows. Your virtual assistant should sound helpful and professional, not robotic. Include personality appropriate to your brand.</p>

                <p><strong>Integration Planning</strong></p>
                <p>Virtual assistants need access to relevant systems—CRM, HR databases, knowledge bases. Plan integrations early to ensure smooth data flow.</p>

                <h3>Phase 3: Training and Testing</h3>
                
                <p><strong>Data Preparation</strong></p>
                <p>Train your AI using real customer inquiries, FAQs, and support tickets. The quality of training data directly impacts performance.</p>

                <p><strong>Beta Testing</strong></p>
                <p>Test with a small user group before full launch. Gather feedback, identify gaps, and refine responses.</p>

                <h3>Phase 4: Launch and Optimization</h3>
                
                <p><strong>Phased Rollout</strong></p>
                <ul>
                    <li>Week 1-2: Pilot with internal team</li>
                    <li>Week 3-4: Limited external release (10% of users)</li>
                    <li>Week 5+: Gradual expansion based on performance</li>
                </ul>

                <p><strong>Continuous Improvement</strong></p>
                <p>Monitor metrics like resolution rate, user satisfaction, and handoff frequency. Use insights to continuously improve your assistant.</p>

                <h3>Common Pitfalls to Avoid</h3>
                <ul>
                    <li>Over-promising capabilities during launch</li>
                    <li>Neglecting to plan for handoffs to humans</li>
                    <li>Insufficient training data</li>
                    <li>Ignoring user feedback after launch</li>
                    <li>Lack of clear escalation paths</li>
                </ul>

                <h3>Success Metrics</h3>
                <div class="modal-stats">
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">80%+</span>
                        <span class="modal-stat-label">Resolution Rate</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">4.5+/5</span>
                        <span class="modal-stat-label">User Satisfaction</span>
                    </div>
                    <div class="modal-stat-item">
                        <span class="modal-stat-number">&lt;5%</span>
                        <span class="modal-stat-label">Handoff Rate</span>
                    </div>
                </div>

                <p>With proper planning and execution, virtual assistants become invaluable team members, handling thousands of inquiries while continuously learning and improving.</p>

                <div class="modal-cta">
                    <p><strong>Ready to implement your virtual assistant?</strong></p>
                    <a href="#contact" class="modal-cta-btn" onclick="closeContentModal()">Get Expert Guidance</a>
                </div>
            `
        }
    }
};

function openSolutionModal(solutionId) {
    openContentModal('solutions', solutionId);
}

function openCaseStudyModal(caseId) {
    openContentModal('caseStudies', caseId);
}

function openArticleModal(articleId) {
    openContentModal('articles', articleId);
}

function openContentModal(category, id) {
    const modal = document.getElementById('contentModal');
    const modalBody = document.getElementById('modalContentBody');
    const content = modalContent[category][id];
    
    if (content) {
        modalBody.innerHTML = `
            <div style="text-align: center; margin-bottom: 30px;">
                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); 
                    border-radius: 20px; display: inline-flex; align-items: center; justify-content: center; 
                    font-size: 2.5rem; color: white; margin-bottom: 20px;">
                    <i class="fas fa-${content.icon}"></i>
                </div>
                <h2>${content.title}</h2>
            </div>
            ${content.content}
        `;
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closeContentModal() {
    const modal = document.getElementById('contentModal');
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
}

// ============= NEW FEATURES ADDED BELOW =============

// Demo Modal Functions
function openDemoModal() {
    const modal = document.getElementById('demoModal');
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeDemoModal() {
    const modal = document.getElementById('demoModal');
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
}

// Event Registration Modal Functions
function openEventModal(eventName, eventDate) {
    const modal = document.getElementById('eventModal');
    document.getElementById('eventModalTitle').textContent = `Register for ${eventName}`;
    document.getElementById('eventName').value = eventName;
    document.getElementById('eventDate').value = eventDate;
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeEventModal() {
    const modal = document.getElementById('eventModal');
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
}

// Demo Form Handling
const demoForm = document.getElementById('demoForm');
if (demoForm) {
    demoForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = new FormData(demoForm);
        formData.append('inquiry_type', 'demo_request');
        
        const submitBtn = demoForm.querySelector('.btn-submit');
        const btnText = submitBtn.querySelector('.btn-text');
        const btnLoading = submitBtn.querySelector('.btn-loading');
        const formMessage = document.getElementById('demoFormMessage');
        
        btnText.style.display = 'none';
        btnLoading.style.display = 'inline';
        submitBtn.disabled = true;
        
        try {
            const response = await fetch('submit-contact.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                formMessage.textContent = result.message;
                formMessage.className = 'form-message success';
                formMessage.style.display = 'block';
                demoForm.reset();
                
                setTimeout(() => {
                    closeDemoModal();
                    formMessage.style.display = 'none';
                }, 3000);
            } else {
                formMessage.textContent = result.message;
                formMessage.className = 'form-message error';
                formMessage.style.display = 'block';
            }
        } catch (error) {
            formMessage.textContent = 'An error occurred. Please try again later.';
            formMessage.className = 'form-message error';
            formMessage.style.display = 'block';
        } finally {
            btnText.style.display = 'inline';
            btnLoading.style.display = 'none';
            submitBtn.disabled = false;
        }
    });
}

// Event Registration Form Handling
const eventRegistrationForm = document.getElementById('eventRegistrationForm');
if (eventRegistrationForm) {
    eventRegistrationForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = new FormData(eventRegistrationForm);
        
        const submitBtn = eventRegistrationForm.querySelector('.btn-submit');
        const btnText = submitBtn.querySelector('.btn-text');
        const btnLoading = submitBtn.querySelector('.btn-loading');
        const formMessage = document.getElementById('eventFormMessage');
        
        btnText.style.display = 'none';
        btnLoading.style.display = 'inline';
        submitBtn.disabled = true;
        
        try {
            const response = await fetch('event-registration.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                formMessage.textContent = result.message;
                formMessage.className = 'form-message success';
                formMessage.style.display = 'block';
                eventRegistrationForm.reset();
                
                setTimeout(() => {
                    closeEventModal();
                    formMessage.style.display = 'none';
                }, 3000);
            } else {
                formMessage.textContent = result.message;
                formMessage.className = 'form-message error';
                formMessage.style.display = 'block';
            }
        } catch (error) {
            formMessage.textContent = 'An error occurred. Please try again later.';
            formMessage.className = 'form-message error';
            formMessage.style.display = 'block';
        } finally {
            btnText.style.display = 'inline';
            btnLoading.style.display = 'none';
            submitBtn.disabled = false;
        }
    });
}

// Newsletter Form Handling (UPDATED to connect to backend)
const newsletterForm = document.getElementById('newsletterForm');
if (newsletterForm) {
    newsletterForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = new FormData(newsletterForm);
        
        try {
            const response = await fetch('newsletter-subscribe.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert(result.message);
                newsletterForm.reset();
            } else {
                alert(result.message);
            }
        } catch (error) {
            alert('An error occurred. Please try again later.');
        }
    });
}