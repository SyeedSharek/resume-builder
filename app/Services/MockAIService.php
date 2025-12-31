<?php

namespace App\Services;

class MockAIService
{
    public function generateContent(string $prompt, string $type): array
    {
        // Simulate API delay
        usleep(500000); // 0.5 seconds

        $templates = [
            'experience' => [
                'job_title' => 'Senior Software Engineer',
                'company_name' => 'Tech Solutions Inc.',
                'location' => 'San Francisco, CA',
                'employment_type' => 'full-time',
                'start_date' => '2021-01-15',
                'end_date' => '2024-03-30',
                'description' => 'Led development of scalable web applications serving 100,000+ users. Architected microservices infrastructure reducing response time by 40%. Mentored 5 junior developers and implemented CI/CD pipelines resulting in 60% faster deployments.'
            ],
            'education' => [
                'institution' => 'Stanford University',
                'degree' => 'Bachelor of Science',
                'field_of_study' => 'Computer Science',
                'grade' => '3.8 GPA',
                'location' => 'Stanford, CA',
                'start_date' => '2018-09-01',
                'end_date' => '2022-06-15',
                'description' => 'Relevant coursework: Data Structures, Algorithms, Machine Learning, Database Systems. Dean\'s List for 3 semesters. President of Computer Science Club.'
            ],
            'project' => [
                'title' => 'E-commerce Platform',
                'technologies' => 'React, Node.js, MongoDB, Express, JWT, Stripe API',
                'start_date' => '2023-01-10',
                'end_date' => '2023-08-20',
                'description' => 'Developed a full-stack e-commerce platform serving 10,000+ users. Implemented secure payment processing, real-time inventory management, and responsive design. Achieved 99.9% uptime and 2-second average page load time.',
                'status' => 'completed'
            ],
            'skill' => [
                'name' => 'JavaScript',
                'level' => 'advanced',
                'category' => 'technical',
                'years_experience' => '5'
            ],
            'certification' => [
                'name' => 'AWS Certified Solutions Architect',
                'issuing_organization' => 'Amazon Web Services',
                'issue_date' => '2023-05-15',
                'expiry_date' => '2026-05-15',
                'description' => 'Validates expertise in designing distributed systems on AWS. Covers compute, networking, storage, and database AWS services for scalable applications.'
            ],
            'award' => [
                'title' => 'Employee of the Year',
                'issuer' => 'Tech Solutions Inc.',
                'date' => '2023-12-15',
                'description' => 'Recognized for outstanding performance and leadership in delivering critical projects ahead of schedule, resulting in 25% increase in team productivity.'
            ],
            'volunteering' => [
                'role' => 'Volunteer Coordinator',
                'organization' => 'Local Food Bank',
                'location' => 'San Francisco, CA',
                'cause' => 'poverty',
                'start_date' => '2022-03-01',
                'end_date' => '2024-01-15',
                'description' => 'Coordinated food distribution efforts for 500+ families weekly. Organized volunteer teams of 20+ members and managed supply logistics, helping reduce food insecurity in the community.'
            ],
            'publication' => [
                'title' => 'Machine Learning Approaches to Web Development',
                'publisher' => 'IEEE Computer Society',
                'authors' => 'John Smith, Jane Doe',
                'publication_date' => '2023-09-20',
                'description' => 'This paper presents novel machine learning techniques for improving web application performance, achieving 15% better response times than existing methods.'
            ],
            'reference' => [
                'name' => 'Sarah Johnson',
                'title' => 'Senior Engineering Manager',
                'company' => 'Tech Solutions Inc.',
                'relationship' => 'supervisor',
                'notes' => 'Sarah was my direct supervisor for 2 years. She can speak to my technical skills, leadership abilities, and project management experience.'
            ],
            'hobby' => [
                'name' => 'Photography',
                'category' => 'arts',
                'description' => 'Passionate landscape photographer with 5+ years experience. Exhibited work in local galleries and won 3 photography contests. Developed strong attention to detail and creative problem-solving skills.'
            ],
            'language' => [
                'name' => 'Spanish',
                'proficiency' => 'fluent',
                'certification' => 'DELE B2 Certificate'
            ],
            'cover_letter' => [
                'opening' => 'Dear Hiring Manager,\n\nI am writing to express my strong interest in the [Position Title] position at [Company Name]. With my extensive background in [relevant field/industry] and proven track record of [key achievement], I am confident that I would be a valuable addition to your team.',
                'body' => 'In my previous role as [Previous Position] at [Previous Company], I successfully [specific achievement with metrics]. This experience has equipped me with [relevant skills] that directly align with the requirements outlined in your job posting. I am particularly drawn to [Company Name] because of [specific reason related to company/role].\n\nMy key qualifications include:\n• [Qualification 1 with specific example]\n• [Qualification 2 with measurable result]\n• [Qualification 3 with relevant experience]\n\nI am excited about the opportunity to contribute to [specific company goal/project] and help [Company Name] achieve [relevant objective].',
                'closing' => 'Thank you for considering my application. I would welcome the opportunity to discuss how my skills and experience can contribute to your team\'s success. I look forward to hearing from you soon.\n\nSincerely,\n[Your Name]',
                'full_letter' => 'Dear Hiring Manager,\n\nI am writing to express my strong interest in the Software Engineer position at TechCorp Inc. With my 5+ years of experience in full-stack development and proven track record of delivering scalable applications, I am confident that I would be a valuable addition to your engineering team.\n\nIn my previous role as Senior Developer at Innovation Labs, I successfully led the development of a microservices architecture that improved system performance by 40% and reduced deployment time by 60%. This experience has equipped me with expertise in React, Node.js, and cloud technologies that directly align with the requirements outlined in your job posting. I am particularly drawn to TechCorp because of your commitment to cutting-edge technology and innovative solutions.\n\nMy key qualifications include:\n• Led cross-functional teams of 8+ developers to deliver projects 20% ahead of schedule\n• Architected and implemented CI/CD pipelines resulting in 99.9% uptime\n• Mentored junior developers, improving team productivity by 35%\n\nI am excited about the opportunity to contribute to TechCorp\'s mission of transforming digital experiences and help drive your next phase of growth.\n\nThank you for considering my application. I would welcome the opportunity to discuss how my skills and experience can contribute to your team\'s success. I look forward to hearing from you soon.\n\nSincerely,\n[Your Name]'
            ]
        ];

        return [
            'success' => true,
            'data' => $templates[$type] ?? ['error' => 'Unknown type']
        ];
    }

    public function generateCoverLetterContent(array $params): array
    {
        usleep(300000);

        $jobTitle = $params['job_title'] ?? 'Software Engineer';
        $companyName = $params['company_name'] ?? 'TechCorp Inc.';
        $applicantName = $params['applicant_name'] ?? '[Your Name]';
        $contentType = $params['content_type'] ?? 'full_letter';
        $tone = $params['tone'] ?? 'professional';

        // 10 sample templates for each content type and tone
        $templates = [
            'opening' => [
                'professional' => [
                    "Dear Hiring Manager,\n\nI am writing to express my strong interest in the {$jobTitle} position at {$companyName}. With my proven track record and passion for excellence, I am excited about the opportunity to contribute to your team's success.",
                    "Dear {$companyName} Team,\n\nI am pleased to submit my application for the {$jobTitle} role. My extensive background and commitment to professional growth make me an ideal candidate for this position.",
                    "Dear Hiring Manager,\n\nHaving researched {$companyName}'s innovative approach to the industry, I am eager to apply for the {$jobTitle} position and contribute to your continued success.",
                    "Dear Recruitment Team,\n\nI am writing to apply for the {$jobTitle} position at {$companyName}. My professional experience and dedication to excellence align perfectly with your requirements.",
                    "Dear Hiring Manager,\n\nI was excited to learn about the {$jobTitle} opportunity at {$companyName}. With my strong background and passion for the field, I am confident I can make a valuable contribution.",
                    "Dear {$companyName} Hiring Team,\n\nI am submitting my application for the {$jobTitle} position. My proven expertise and commitment to quality work make me an excellent fit for your organization.",
                    "Dear Hiring Manager,\n\nI am writing to express my interest in joining {$companyName} as a {$jobTitle}. My professional background and skills align well with your team's needs.",
                    "Dear Recruitment Team,\n\nI am pleased to apply for the {$jobTitle} role at {$companyName}. My experience and dedication to professional excellence make me a strong candidate.",
                    "Dear Hiring Manager,\n\nAfter learning about {$companyName}'s reputation for innovation, I am excited to apply for the {$jobTitle} position and contribute to your team's success.",
                    "Dear {$companyName} Team,\n\nI am writing to apply for the {$jobTitle} position. My professional experience and commitment to delivering results make me an ideal candidate."
                ],
                'enthusiastic' => [
                    "Dear {$companyName} Team,\n\nI was thrilled to discover the {$jobTitle} opening at {$companyName}! Your company's innovative approach perfectly aligns with my career aspirations.",
                    "Dear Hiring Manager,\n\nWhat an exciting opportunity! I am absolutely delighted to apply for the {$jobTitle} position at {$companyName}. This role represents everything I've been working toward.",
                    "Dear {$companyName} Team,\n\nI couldn't be more excited about the {$jobTitle} position! Your company's mission resonates deeply with my professional values and goals.",
                    "Dear Hiring Manager,\n\nI am genuinely excited to submit my application for the {$jobTitle} role at {$companyName}. This opportunity feels like the perfect next step in my career journey.",
                    "Dear {$companyName} Hiring Team,\n\nWhat a fantastic opportunity! I am thrilled to apply for the {$jobTitle} position and potentially join your amazing team.",
                    "Dear Hiring Manager,\n\nI am incredibly excited about the {$jobTitle} opening at {$companyName}! Your company's innovative culture is exactly what I've been looking for.",
                    "Dear {$companyName} Team,\n\nI was absolutely delighted to learn about the {$jobTitle} position! This role perfectly matches my passion and professional aspirations.",
                    "Dear Hiring Manager,\n\nWhat an amazing opportunity! I am thrilled to apply for the {$jobTitle} position at {$companyName} and contribute to your dynamic team.",
                    "Dear {$companyName} Hiring Team,\n\nI couldn't contain my excitement when I saw the {$jobTitle} posting! This role represents the perfect blend of my skills and interests.",
                    "Dear Hiring Manager,\n\nI am genuinely thrilled about the {$jobTitle} opportunity at {$companyName}! Your company's vision aligns perfectly with my career goals."
                ],
                'direct' => [
                    "Dear Hiring Manager,\n\nI am applying for the {$jobTitle} position at {$companyName}. My experience and skills make me an ideal candidate for this role.",
                    "Dear {$companyName} Team,\n\nI am submitting my application for the {$jobTitle} position. My qualifications directly match your requirements.",
                    "Dear Hiring Manager,\n\nI am interested in the {$jobTitle} role at {$companyName}. My background and expertise align with your needs.",
                    "Dear Recruitment Team,\n\nI am applying for the {$jobTitle} position. My professional experience makes me a strong candidate for this role.",
                    "Dear Hiring Manager,\n\nI would like to be considered for the {$jobTitle} position at {$companyName}. My skills and experience are well-suited for this role.",
                    "Dear {$companyName} Team,\n\nI am writing to apply for the {$jobTitle} position. My qualifications and experience make me an excellent fit.",
                    "Dear Hiring Manager,\n\nI am submitting my application for the {$jobTitle} role. My background directly addresses your requirements.",
                    "Dear Recruitment Team,\n\nI am applying for the {$jobTitle} position at {$companyName}. My experience and skills match your needs.",
                    "Dear Hiring Manager,\n\nI am interested in joining {$companyName} as a {$jobTitle}. My qualifications align with your requirements.",
                    "Dear {$companyName} Team,\n\nI am applying for the {$jobTitle} position. My professional background makes me a suitable candidate."
                ]
            ],
            'body' => [
                'professional' => [
                    "In my previous roles, I have consistently delivered exceptional results. My experience includes:\n\n• Successfully managing complex projects from conception to completion\n• Collaborating with cross-functional teams to achieve organizational goals\n• Implementing innovative solutions that drive efficiency and growth\n\nI am particularly drawn to {$companyName} because of your reputation for innovation.",
                    "Throughout my career, I have developed a strong foundation in key areas relevant to this role:\n\n• Leading strategic initiatives that resulted in measurable business impact\n• Building and maintaining relationships with stakeholders at all levels\n• Driving process improvements that enhanced operational efficiency\n\n{$companyName}'s commitment to excellence aligns perfectly with my professional values.",
                    "My professional background has equipped me with the skills essential for success in this position:\n\n• Managing high-priority projects with tight deadlines and complex requirements\n• Mentoring team members and fostering collaborative work environments\n• Analyzing data to inform strategic decision-making processes\n\nI am impressed by {$companyName}'s industry leadership and would welcome the opportunity to contribute.",
                    "In my current role, I have demonstrated expertise in areas directly relevant to this position:\n\n• Developing and implementing solutions that improved productivity by 30%\n• Coordinating with diverse teams to deliver projects on time and within budget\n• Identifying opportunities for innovation and driving continuous improvement\n\n{$companyName}'s reputation for fostering professional growth makes this opportunity particularly appealing.",
                    "My professional experience has provided me with a comprehensive skill set that includes:\n\n• Leading cross-functional initiatives that delivered significant business value\n• Establishing best practices that improved team performance and efficiency\n• Communicating complex concepts to both technical and non-technical audiences\n\nI am excited about the possibility of bringing these skills to {$companyName}.",
                    "Throughout my career, I have consistently demonstrated my ability to:\n\n• Execute strategic projects that align with organizational objectives\n• Collaborate effectively with teams across different departments and time zones\n• Adapt quickly to new technologies and changing business requirements\n\n{$companyName}'s innovative approach to the industry strongly resonates with my professional philosophy.",
                    "My professional journey has been marked by achievements that directly relate to this role:\n\n• Spearheading initiatives that resulted in cost savings of over $500K annually\n• Building high-performing teams through effective leadership and mentorship\n• Implementing quality assurance processes that reduced errors by 40%\n\nI am particularly attracted to {$companyName} because of your commitment to sustainable growth.",
                    "In my previous positions, I have developed expertise in key areas that are essential for this role:\n\n• Managing stakeholder relationships and ensuring alignment on project objectives\n• Utilizing data analytics to drive informed business decisions\n• Leading change management initiatives that improved organizational efficiency\n\n{$companyName}'s focus on innovation and employee development makes this an ideal opportunity.",
                    "My professional background includes significant experience in:\n\n• Designing and implementing scalable solutions that support business growth\n• Facilitating collaboration between technical and business teams\n• Establishing metrics and KPIs to measure project success and ROI\n\nI am drawn to {$companyName} because of your reputation for excellence and commitment to your employees.",
                    "Throughout my career, I have built a track record of success that includes:\n\n• Leading digital transformation initiatives that modernized legacy systems\n• Developing training programs that improved team capabilities and performance\n• Creating documentation and processes that enhanced operational consistency\n\n{$companyName}'s vision for the future aligns perfectly with my professional aspirations."
                ],
                'enthusiastic' => [
                    "What excites me most is the chance to work with {$companyName}'s talented team! My background includes:\n\n• Leading high-impact initiatives that exceeded targets by 25%\n• Building strong relationships with stakeholders\n• Continuously learning and adapting to new technologies\n\nI'm passionate about contributing to {$companyName}'s mission!",
                    "I'm absolutely energized by the possibility of joining {$companyName}! My experience includes:\n\n• Driving innovative projects that transformed business processes\n• Collaborating with amazing teams to achieve extraordinary results\n• Embracing challenges and turning them into opportunities for growth\n\nI can't wait to bring this energy and expertise to your team!",
                    "The opportunity to work at {$companyName} fills me with excitement! I've successfully:\n\n• Led breakthrough initiatives that revolutionized workflow efficiency\n• Mentored colleagues and watched them flourish in their careers\n• Pioneered creative solutions that delighted customers and stakeholders\n\nI'm thrilled about the possibility of making a similar impact at {$companyName}!",
                    "I'm genuinely passionate about what {$companyName} represents! My achievements include:\n\n• Spearheading game-changing projects that exceeded all expectations\n• Building incredible partnerships that drove mutual success\n• Constantly pushing boundaries to deliver exceptional results\n\nI'm excited to channel this passion into contributing to your team's success!",
                    "Working at {$companyName} would be a dream come true! I've demonstrated my ability to:\n\n• Transform challenges into opportunities for innovation and growth\n• Inspire teams to achieve goals they never thought possible\n• Create solutions that make a real difference in people's lives\n\nI'm eager to bring this enthusiasm and drive to your organization!",
                    "I'm incredibly motivated by {$companyName}'s vision! My professional journey includes:\n\n• Leading transformative initiatives that reshaped entire departments\n• Fostering cultures of innovation and continuous improvement\n• Delivering results that consistently exceeded stakeholder expectations\n\nI'm excited about the opportunity to contribute to your continued success!",
                    "The chance to join {$companyName} is absolutely thrilling! I've successfully:\n\n• Championed innovative approaches that became industry best practices\n• Built dynamic teams that consistently outperformed their goals\n• Embraced emerging technologies to create competitive advantages\n\nI'm passionate about bringing this innovative spirit to your team!",
                    "I'm genuinely excited about {$companyName}'s future! My experience includes:\n\n• Launching groundbreaking initiatives that generated significant ROI\n• Cultivating relationships that opened doors to new opportunities\n• Adapting quickly to change and helping others do the same\n\nI can't wait to contribute to your team's amazing work!",
                    "The opportunity at {$companyName} perfectly aligns with my passion! I've achieved:\n\n• Revolutionary improvements in process efficiency and team productivity\n• Outstanding results through creative problem-solving and collaboration\n• Recognition for innovation and leadership in challenging environments\n\nI'm thrilled about the possibility of bringing this energy to your organization!",
                    "I'm absolutely inspired by what {$companyName} is accomplishing! My background includes:\n\n• Pioneering solutions that transformed how teams approach complex challenges\n• Building bridges between different departments to achieve common goals\n• Consistently exceeding performance metrics while maintaining high quality standards\n\nI'm excited to contribute my passion and expertise to your incredible team!"
                ],
                'direct' => [
                    "My qualifications include:\n\n• Relevant experience in the field\n• Proven ability to deliver results\n• Strong technical and communication skills\n\nI am confident my background aligns with your requirements.",
                    "My key strengths are:\n\n• 5+ years of industry experience\n• Track record of successful project completion\n• Expertise in relevant technologies and methodologies\n\nThese qualifications make me well-suited for this position.",
                    "I offer:\n\n• Demonstrated expertise in core competencies\n• History of meeting deadlines and exceeding expectations\n• Strong analytical and problem-solving abilities\n\nMy experience directly matches your job requirements.",
                    "My background includes:\n\n• Extensive experience in similar roles\n• Proven results in challenging environments\n• Technical proficiency and leadership capabilities\n\nI am prepared to contribute immediately to your team.",
                    "I bring:\n\n• Solid foundation in industry best practices\n• Consistent performance in high-pressure situations\n• Effective communication and collaboration skills\n\nMy qualifications align well with this opportunity.",
                    "My experience encompasses:\n\n• Comprehensive knowledge of industry standards\n• Successful completion of complex projects\n• Ability to work independently and as part of a team\n\nI am ready to apply these skills in this role.",
                    "I possess:\n\n• Relevant educational background and certifications\n• Practical experience in similar environments\n• Strong work ethic and attention to detail\n\nThese attributes make me a suitable candidate for this position.",
                    "My qualifications feature:\n\n• Proven track record in comparable roles\n• Technical expertise and continuous learning mindset\n• Effective project management and organizational skills\n\nI am confident I can meet your expectations.",
                    "I have:\n\n• Substantial experience in the required areas\n• History of delivering quality work on schedule\n• Strong interpersonal and professional skills\n\nMy background is well-matched to your needs.",
                    "My credentials include:\n\n• Relevant professional experience and achievements\n• Demonstrated ability to adapt and learn quickly\n• Commitment to maintaining high standards\n\nI am prepared to contribute effectively to your organization."
                ]
            ],
            'closing' => [
                'professional' => [
                    "Thank you for considering my application. I would welcome the opportunity to discuss how my experience can contribute to {$companyName}'s success.\n\nSincerely,\n{$applicantName}",
                    "I appreciate your time and consideration. I look forward to the possibility of discussing how I can contribute to {$companyName}'s continued growth.\n\nBest regards,\n{$applicantName}",
                    "Thank you for reviewing my application. I would be pleased to discuss how my background aligns with {$companyName}'s objectives.\n\nRespectfully,\n{$applicantName}",
                    "I am grateful for your consideration and would welcome the opportunity to discuss my qualifications further.\n\nSincerely,\n{$applicantName}",
                    "Thank you for your time and consideration. I look forward to the opportunity to contribute to {$companyName}'s success.\n\nBest regards,\n{$applicantName}",
                    "I appreciate your consideration of my application and would be delighted to discuss how I can add value to your team.\n\nSincerely,\n{$applicantName}",
                    "Thank you for considering my candidacy. I would welcome the chance to discuss my qualifications in more detail.\n\nRespectfully,\n{$applicantName}",
                    "I am grateful for your time and would be honored to discuss how I can contribute to {$companyName}'s objectives.\n\nBest regards,\n{$applicantName}",
                    "Thank you for your consideration. I look forward to the possibility of joining {$companyName} and contributing to your team's success.\n\nSincerely,\n{$applicantName}",
                    "I appreciate your time and consideration. I would be pleased to discuss how my experience can benefit {$companyName}.\n\nRespectfully,\n{$applicantName}"
                ],
                'enthusiastic' => [
                    "I'm excited about joining the {$companyName} team! Thank you for your consideration.\n\nBest regards,\n{$applicantName}",
                    "I can't wait to hear from you and hopefully join your amazing team! Thank you for this incredible opportunity.\n\nWith enthusiasm,\n{$applicantName}",
                    "Thank you for considering my application! I'm thrilled about the possibility of contributing to {$companyName}'s success.\n\nEagerly yours,\n{$applicantName}",
                    "I'm genuinely excited about this opportunity! Thank you for your time and consideration.\n\nWith great enthusiasm,\n{$applicantName}",
                    "Thank you for this amazing opportunity! I'm looking forward to potentially joining your fantastic team.\n\nExcitedly,\n{$applicantName}",
                    "I'm thrilled about the possibility of working with {$companyName}! Thank you for your consideration.\n\nWith excitement,\n{$applicantName}",
                    "Thank you for considering my application! I'm passionate about contributing to {$companyName}'s mission.\n\nEnthusiastically yours,\n{$applicantName}",
                    "I'm absolutely excited about this opportunity! Thank you for your time and consideration.\n\nWith anticipation,\n{$applicantName}",
                    "Thank you for this wonderful opportunity! I'm eager to discuss how I can contribute to your team's success.\n\nWith enthusiasm,\n{$applicantName}",
                    "I'm genuinely thrilled about joining {$companyName}! Thank you for considering my application.\n\nExcitedly yours,\n{$applicantName}"
                ],
                'direct' => [
                    "I look forward to discussing this opportunity further.\n\nThank you,\n{$applicantName}",
                    "Please contact me to schedule an interview. Thank you for your consideration.\n\n{$applicantName}",
                    "I am available for an interview at your convenience. Thank you.\n\n{$applicantName}",
                    "I would appreciate the opportunity to discuss my qualifications with you.\n\nThank you,\n{$applicantName}",
                    "Please let me know if you need any additional information. Thank you.\n\n{$applicantName}",
                    "I am ready to discuss how I can contribute to your team.\n\nThank you,\n{$applicantName}",
                    "I look forward to your response. Thank you for your time.\n\n{$applicantName}",
                    "Please contact me if you have any questions. Thank you.\n\n{$applicantName}",
                    "I am available to discuss this position at your convenience.\n\nThank you,\n{$applicantName}",
                    "I look forward to hearing from you soon.\n\nThank you,\n{$applicantName}"
                ]
            ]
        ];

        // Randomly select from the 10 templates for each section
        $randomIndex = array_rand($templates['opening'][$tone]);
        
        if ($contentType === 'full_letter') {
            $openingIndex = array_rand($templates['opening'][$tone]);
            $bodyIndex = array_rand($templates['body'][$tone]);
            $closingIndex = array_rand($templates['closing'][$tone]);
            
            $content = $templates['opening'][$tone][$openingIndex] . "\n\n" . 
                      $templates['body'][$tone][$bodyIndex] . "\n\n" . 
                      $templates['closing'][$tone][$closingIndex];
        } else {
            $content = $templates[$contentType][$tone][$randomIndex] ?? $templates['opening']['professional'][0];
        }

        return [
            'success' => true,
            'data' => [
                'content' => $content,
                'word_count' => str_word_count(strip_tags($content)),
                'tone' => $tone,
                'suggestions' => [
                    'Personalize with company research',
                    'Add quantifiable achievements',
                    'Include job description keywords',
                    'Proofread carefully'
                ]
            ]
        ];
    }
}