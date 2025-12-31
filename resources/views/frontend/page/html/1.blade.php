<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Jonathan Patterson - Resume | talent-Hub')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body style="margin: 0; padding: 20px; background-color: #f5f5f5; font-family: 'Inter', Arial, sans-serif;">
    
    <div style="width: 842px; height: 1191px; background-color: white; margin: 0 auto; display: flex; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
        
        <!-- Left Column -->
        <div style="width: 300px; background: linear-gradient(135deg, #e8e8e8 0%, #d0d0d0 100%); padding: 40px 30px; box-sizing: border-box;">
            
            <!-- Profile Image -->
            <div style="width: 200px; height: 200px; border-radius: 100px; overflow: hidden; margin: 0 auto 30px auto; border: 8px solid white; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <img src="{{asset('assets/images/profile.jpg')}}" style="width: 100%; height: 100%; object-fit: cover;" alt="Jonathan Patterson">
            </div>

            <!-- Education Section -->
            <div style="margin-bottom: 35px;">
                <h2 style="color: #333; font-size: 18px; font-weight: 600; margin: 0 0 20px 0; text-transform: uppercase; letter-spacing: 0.5px; position: relative;">
                    EDUCATION
                    <div style="width: 60px; height: 2px; background-color: #666; margin-top: 8px;"></div>
                </h2>
                
                <div style="margin-bottom: 20px;">
                    <div style="color: #333; font-weight: 600; font-size: 13px; margin-bottom: 3px;">2014 - 2017</div>
                    <div style="color: #333; font-weight: 700; font-size: 14px; line-height: 1.3; margin-bottom: 8px;">BACHELOR OF DESIGN<br>WARDIERE UNIVERSITY</div>
                    <ul style="margin: 0; padding-left: 15px; color: #555; font-size: 13px;">
                        <li style="margin-bottom: 3px;">Graduated in Web Designing.</li>
                    </ul>
                </div>
                
                <div>
                    <div style="color: #333; font-weight: 600; font-size: 13px; margin-bottom: 3px;">2012 - 2015</div>
                    <div style="color: #333; font-weight: 700; font-size: 14px; line-height: 1.3; margin-bottom: 8px;">BACHELOR OF DESIGN<br>WARDIERE UNIVERSITY</div>
                    <ul style="margin: 0; padding-left: 15px; color: #555; font-size: 13px;">
                        <li style="margin-bottom: 3px;">Graduated in Web Designing.</li>
                    </ul>
                </div>
            </div>

            <!-- Skills Section -->
            <div style="margin-bottom: 35px;">
                <h2 style="color: #333; font-size: 18px; font-weight: 600; margin: 0 0 20px 0; text-transform: uppercase; letter-spacing: 0.5px; position: relative;">
                    SKILLS
                    <div style="width: 60px; height: 2px; background-color: #666; margin-top: 8px;"></div>
                </h2>
                
                <ul style="margin: 0; padding-left: 15px; color: #555; font-size: 14px; line-height: 1.6;">
                    <li style="margin-bottom: 8px;">Management Skills</li>
                    <li style="margin-bottom: 8px;">Creativity</li>
                    <li style="margin-bottom: 8px;">Digital Marketing</li>
                    <li style="margin-bottom: 8px;">Negotiation</li>
                    <li style="margin-bottom: 8px;">Critical Thinking</li>
                    <li style="margin-bottom: 8px;">Leadership</li>
                </ul>
            </div>

            <!-- Languages Section -->
            <div style="margin-bottom: 35px;">
                <h2 style="color: #333; font-size: 18px; font-weight: 600; margin: 0 0 20px 0; text-transform: uppercase; letter-spacing: 0.5px; position: relative;">
                    LANGUAGES
                    <div style="width: 60px; height: 2px; background-color: #666; margin-top: 8px;"></div>
                </h2>
                
                <ul style="margin: 0; padding-left: 15px; color: #555; font-size: 14px; line-height: 1.6;">
                    <li style="margin-bottom: 8px;">English</li>
                    <li style="margin-bottom: 8px;">German (basic)</li>
                    <li style="margin-bottom: 8px;">Spanish (basic)</li>
                </ul>
            </div>

            <!-- Contact Section -->
            <div>
                <h2 style="color: #333; font-size: 18px; font-weight: 600; margin: 0 0 20px 0; text-transform: uppercase; letter-spacing: 0.5px; position: relative;">
                    CONTACT
                    <div style="width: 60px; height: 2px; background-color: #666; margin-top: 8px;"></div>
                </h2>
                
                <div style="color: #555; font-size: 13px; line-height: 1.8;">
                    <div style="margin-bottom: 12px; display: flex; align-items: center;">
                        <span style="margin-right: 8px;">📞</span>
                        +123-456-7890
                    </div>
                    <div style="margin-bottom: 12px; display: flex; align-items: center;">
                        <span style="margin-right: 8px;">✉️</span>
                        hello@reallygreatsite.com
                    </div>
                    <div style="margin-bottom: 12px; display: flex; align-items: center;">
                        <span style="margin-right: 8px;">📍</span>
                        123 Anywhere St., Any City
                    </div>
                    <div style="display: flex; align-items: center;">
                        <span style="margin-right: 8px;">🌐</span>
                        www.reallygreatsite.com
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div style="width: 542px; background: linear-gradient(135deg, #777 0%, #555 100%); padding: 40px 45px; box-sizing: border-box; color: white; position: relative;">
            
            <!-- Header -->
            <div style="margin-bottom: 40px;">
                <h1 style="font-size: 42px; font-weight: 300; margin: 0; letter-spacing: 3px; text-transform: uppercase; line-height: 1.1;">
                    JONATHAN<br>PATTERSON
                </h1>
                <div style="font-size: 16px; font-weight: 400; margin-top: 15px; letter-spacing: 1px; opacity: 0.9;">
                    Art Director
                </div>
            </div>

            <!-- Profile Info -->
            <div style="margin-bottom: 40px;">
                <h2 style="font-size: 18px; font-weight: 600; margin: 0 0 20px 0; text-transform: uppercase; letter-spacing: 0.5px; position: relative;">
                    PROFILE INFO
                    <div style="width: 80px; height: 2px; background-color: white; margin-top: 8px; opacity: 0.8;"></div>
                </h2>
                <p style="color: rgba(255,255,255,0.9); font-size: 14px; line-height: 1.6; margin: 0; text-align: justify;">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam quis nostrud exercitation.
                </p>
            </div>

            <!-- Experience -->
            <div style="margin-bottom: 40px;">
                <h2 style="font-size: 18px; font-weight: 600; margin: 0 0 25px 0; text-transform: uppercase; letter-spacing: 0.5px; position: relative;">
                    EXPERIENCE
                    <div style="width: 80px; height: 2px; background-color: white; margin-top: 8px; opacity: 0.8;"></div>
                </h2>
                
                <!-- Experience Item 1 -->
                <div style="display: flex; margin-bottom: 30px; position: relative;">
                    <div style="width: 16px; height: 16px; border-radius: 8px; background-color: white; margin-right: 20px; margin-top: 2px; flex-shrink: 0; position: relative; z-index: 2;"></div>
                    <div style="flex: 1;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                            <div>
                                <div style="font-weight: 700; font-size: 15px; margin-bottom: 2px;">SENIOR GRAPHIC DESIGNER</div>
                                <div style="font-weight: 600; font-size: 13px; opacity: 0.9;">STUDIO SHODWE</div>
                            </div>
                            <div style="font-size: 13px; font-weight: 500; opacity: 0.8; white-space: nowrap;">2020 - 2023</div>
                        </div>
                        <p style="color: rgba(255,255,255,0.85); font-size: 13px; line-height: 1.5; margin: 0;">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                        </p>
                    </div>
                </div>
                
                <!-- Timeline Line -->
                <div style="position: absolute; left: 53px; top: 350px; width: 2px; height: 180px; background-color: rgba(255,255,255,0.3);"></div>
                
                <!-- Experience Item 2 -->
                <div style="display: flex; margin-bottom: 30px; position: relative;">
                    <div style="width: 16px; height: 16px; border-radius: 8px; background-color: white; margin-right: 20px; margin-top: 2px; flex-shrink: 0; position: relative; z-index: 2;"></div>
                    <div style="flex: 1;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                            <div>
                                <div style="font-weight: 700; font-size: 15px; margin-bottom: 2px;">SENIOR GRAPHIC DESIGNER</div>
                                <div style="font-weight: 600; font-size: 13px; opacity: 0.9;">INGOUDE COMPANY</div>
                            </div>
                            <div style="font-size: 13px; font-weight: 500; opacity: 0.8; white-space: nowrap;">2018 - 2020</div>
                        </div>
                        <p style="color: rgba(255,255,255,0.85); font-size: 13px; line-height: 1.5; margin: 0;">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                        </p>
                    </div>
                </div>
                
                <!-- Experience Item 3 -->
                <div style="display: flex; margin-bottom: 30px; position: relative;">
                    <div style="width: 16px; height: 16px; border-radius: 8px; background-color: white; margin-right: 20px; margin-top: 2px; flex-shrink: 0; position: relative; z-index: 2;"></div>
                    <div style="flex: 1;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                            <div>
                                <div style="font-weight: 700; font-size: 15px; margin-bottom: 2px;">SENIOR GRAPHIC DESIGNER</div>
                                <div style="font-weight: 600; font-size: 13px; opacity: 0.9;">KEITHSTON AND PARTNERS</div>
                            </div>
                            <div style="font-size: 13px; font-weight: 500; opacity: 0.8; white-space: nowrap;">2018 - 2020</div>
                        </div>
                        <p style="color: rgba(255,255,255,0.85); font-size: 13px; line-height: 1.5; margin: 0;">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Achievement -->
            <div>
                <h2 style="font-size: 18px; font-weight: 600; margin: 0 0 20px 0; text-transform: uppercase; letter-spacing: 0.5px; position: relative;">
                    ACHIEVEMENT
                    <div style="width: 80px; height: 2px; background-color: white; margin-top: 8px; opacity: 0.8;"></div>
                </h2>
                
                <div style="display: flex; gap: 40px;">
                    <div style="flex: 1;">
                        <div style="font-weight: 600; font-size: 14px; margin-bottom: 8px;">• 2013 - 2015</div>
                        <p style="color: rgba(255,255,255,0.9); font-size: 13px; line-height: 1.5; margin: 0;">
                            Reduced the production cost by 20% in the second year of internship.
                        </p>
                    </div>
                    <div style="flex: 1;">
                        <div style="font-weight: 600; font-size: 14px; margin-bottom: 8px;">• 2015 - 2020</div>
                        <p style="color: rgba(255,255,255,0.9); font-size: 13px; line-height: 1.5; margin: 0;">
                            Managed five projects in our company worth over $100million.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>