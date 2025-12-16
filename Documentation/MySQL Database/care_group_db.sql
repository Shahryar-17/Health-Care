-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 28, 2025 at 08:56 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `care_group_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appointment_date` date NOT NULL,
  `booking_date` datetime NOT NULL,
  `appointment_time` time NOT NULL,
  `status` enum('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_id`, `doctor_id`, `appointment_date`, `booking_date`, `appointment_time`, `status`) VALUES
(8, 1, 1, '2025-08-30', '2025-08-11 17:10:40', '20:10:00', 'pending'),
(9, 1, 1, '2025-08-15', '2025-08-15 00:35:20', '10:00:00', 'pending'),
(10, 6, 1, '2025-08-18', '2025-08-16 09:14:55', '12:00:00', 'pending'),
(11, 1, 1, '2025-08-21', '2025-08-20 15:54:01', '09:30:00', 'pending'),
(12, 1, 1, '2025-08-26', '2025-08-20 16:13:58', '10:30:00', 'pending'),
(13, 1, 6, '2025-08-28', '2025-08-22 20:15:12', '14:30:00', 'pending'),
(14, 7, 14, '2025-09-04', '2025-08-22 23:49:50', '11:00:00', 'pending'),
(15, 11, 12, '2025-08-31', '2025-08-28 20:29:21', '16:30:00', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `name`) VALUES
(13, 'Ankara'),
(3, 'Austin'),
(26, 'Berlin'),
(19, 'Buenos Aires'),
(21, 'Cairo'),
(27, 'Copenhagen'),
(4, 'Denver'),
(10, 'Gurgaon'),
(11, 'Istanbul'),
(9, 'Karachi'),
(24, 'Lisbon'),
(22, 'Mexico City'),
(25, 'Moscow'),
(14, 'New Delhi'),
(1, 'New York'),
(16, 'Paris'),
(8, 'Pia'),
(2, 'Portland'),
(18, 'Rome'),
(17, 'San Francisco'),
(5, 'Seattle'),
(12, 'Seoul'),
(23, 'Shanghai'),
(20, 'St. Petersburg'),
(15, 'Tokyo');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `submission_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `submission_date`) VALUES
(1, 'John Doe', 'johndoe@example.com', 'Message', 'Nice work!', '2025-08-23 02:15:02');

-- --------------------------------------------------------

--
-- Table structure for table `content`
--

CREATE TABLE `content` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `type` enum('disease','prevention','news','invention') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `diseases`
--

CREATE TABLE `diseases` (
  `id` int(11) NOT NULL,
  `disease_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `prevention_tips` text DEFAULT NULL,
  `treatment_cures` text DEFAULT NULL,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `diseases`
--

INSERT INTO `diseases` (`id`, `disease_name`, `description`, `prevention_tips`, `treatment_cures`, `last_updated`, `image_url`) VALUES
(1, 'Flu [ Influenza ]', 'The flu is a contagious respiratory illness caused by influenza viruses. It can cause mild to severe illness, and at times can lead to death. Symptoms include fever, cough, sore throat, runny or stuffy nose, muscle or body aches, headaches, and fatigue.', 'The best way to prevent the flu is by getting an annual flu shot. You should also wash your hands frequently with soap and water, avoid touching your eyes, nose, and mouth, and stay home when you are sick to prevent spreading the virus to others.', 'Most people who get the flu will recover in a few days to less than two weeks without needing medical treatment. The best way to recover is to get plenty of rest and drink lots of fluids. Over-the-counter medications can help manage symptoms like fever and body aches. In some cases, a doctor may prescribe antiviral drugs.', '2025-08-17 19:38:49', 'disease_68a21b48c10e63.63278207.jpg'),
(2, 'Common Cold', 'The common cold is a viral infectious disease of the upper respiratory tract that primarily affects the nose. Symptoms include coughing, sore throat, runny nose, sneezing, and fever which usually resolve in seven to ten days. There is no cure for the common cold, but its symptoms can be treated.', 'Avoid close contact with sick people, and wash your hands often with soap and water for at least 20 seconds. Avoid touching your eyes, nose, and mouth with unwashed hands.', 'There is no cure for a cold, and antibiotics are ineffective. Treatment is symptomatic. This includes rest, hydration, gargling with warm salt water to relieve a sore throat, and over-the-counter pain relievers.', '2025-08-17 19:38:57', 'disease_68a1f06f648dc6.65730578.jpg'),
(3, 'COVID-19', 'COVID-19 is an infectious disease caused by the SARS-CoV-2 virus. It mainly spreads from person to person through respiratory droplets produced when an infected person coughs, sneezes, or talks. While many people experience mild to moderate respiratory illness and recover without special treatment, older adults and people with underlying medical conditions are more likely to develop severe disease.', 'The best ways to prevent COVID-19 include getting vaccinated, wearing a mask in crowded indoor spaces, practicing good hand hygiene, and maintaining physical distance from others. It is also important to get tested if you have symptoms and to isolate yourself to avoid spreading the virus.', 'There is no single cure for COVID-19. Treatment is primarily supportive, aimed at relieving symptoms. This may include fever reducers, cough medicines, and staying hydrated. For severe cases, doctors may use antiviral medications or other treatments like monoclonal antibodies.', '2025-08-17 17:54:22', 'disease_68a2174e87b5d2.71190252.avif'),
(4, 'Diabetes', 'Diabetes is a chronic health condition that affects how your body turns food into energy. Your body breaks down the food you eat into sugar (glucose) and releases it into your bloodstream. When your blood sugar goes up, it signals your pancreas to release insulin. Insulin acts like a key to let the blood sugar into your body’s cells for use as energy. With diabetes, your body either doesn’t make enough insulin or can’t use the insulin it makes as well as it should. When there isn\'t enough insulin or cells stop responding to insulin, too much blood sugar stays in your bloodstream, which can lead to serious health problems over time.', 'While there\'s no way to prevent Type 1 diabetes, you can reduce your risk of Type 2 diabetes by maintaining a healthy weight, exercising regularly, and eating a balanced diet rich in fiber and low in sugar and unhealthy fats.', 'There is currently no cure for diabetes. The condition is managed with medication and lifestyle changes. This includes regular monitoring of blood sugar levels, insulin injections or other oral medications, a healthy diet, and physical activity.', '2025-08-23 18:43:13', 'disease_68a21ae53d5ea5.82364927.jpeg'),
(5, 'Hypertension [ High Blood Pressure ]', 'Hypertension, commonly known as high blood pressure, is a serious medical condition where the force of the blood pushing against the artery walls is consistently too high. The heart works harder to pump blood, and the arteries are under constant strain. Over time, this can damage the blood vessels and lead to severe health issues such as heart disease, stroke, and kidney failure.', 'To help prevent hypertension, it is recommended to maintain a healthy weight, limit sodium intake, eat a diet rich in fruits and vegetables, exercise regularly, and limit alcohol consumption. Managing stress and avoiding smoking are also crucial for maintaining healthy blood pressure.', 'There is no cure for hypertension, but it can be effectively managed. Treatment typically involves a combination of lifestyle modifications, similar to the prevention tips, and medication. Common medications include diuretics, beta-blockers, ACE inhibitors, and calcium channel blockers, which help lower blood pressure and reduce the risk of complications.', '2025-08-17 18:29:31', 'disease_68a21f8b05c892.20039651.jpg'),
(6, 'Coronary Artery Disease [ CAD ]', 'Coronary Artery Disease (CAD) is a condition in which the major blood vessels that supply the heart become damaged or diseased. It is often caused by the buildup of a waxy substance called plaque, which narrows the arteries and reduces blood flow to the heart. This can lead to chest pain (angina), shortness of breath, and, over time, can result in a heart attack.', 'Preventing CAD involves adopting a healthy lifestyle. This includes maintaining a balanced diet low in saturated fats and cholesterol, engaging in regular physical activity, managing stress, and quitting smoking. Regular check-ups with a doctor to monitor cholesterol and blood pressure levels are also vital for early detection and management.', 'While there is no definitive cure for CAD, it can be managed and its progression can be slowed. Treatment options include lifestyle changes, medications such as statins to lower cholesterol and aspirin to prevent blood clots, and medical procedures like angioplasty or bypass surgery in more severe cases.', '2025-08-17 19:16:00', 'disease_68a22a70d946c8.53014339.jpg'),
(7, 'Chronic Obstructive Pulmonary Disease [ COPD ]', 'Chronic Obstructive Pulmonary Disease, or COPD, is a group of progressive lung diseases, with the two most common being emphysema and chronic bronchitis. COPD makes it difficult to breathe because the airways in the lungs become inflamed and thickened, and the tissues that help move oxygen in and out of the lungs are destroyed. This causes coughing, wheezing, and shortness of breath, particularly during physical activity. The primary cause of COPD is long-term exposure to irritants, with cigarette smoke being the most common.', 'The most effective way to prevent COPD is to avoid smoking and exposure to secondhand smoke. For those in certain occupations, wearing a mask to avoid inhaling dust and chemical fumes can also help. Living a healthy lifestyle, including regular exercise and a balanced diet, supports overall lung health and can help manage risk factors.', 'There is currently no cure for COPD, but its symptoms can be managed and the disease\'s progression can be slowed. Treatment often involves a combination of bronchodilator medications to relax the airways, inhaled steroids to reduce inflammation, oxygen therapy, and pulmonary rehabilitation. In severe cases, surgery may be an option.', '2025-08-17 19:19:41', 'disease_68a22b4db6ddb6.33678458.webp'),
(8, 'Asthma', 'Asthma is a chronic lung disease that inflames and narrows the airways, making it difficult to breathe. During an asthma attack, the lining of the airways swells, and the muscles around the airways tighten, which reduces the amount of air that can pass through. This can lead to symptoms like wheezing, coughing, chest tightness, and shortness of breath. Asthma can be triggered by a variety of factors, including allergies, exercise, cold air, or respiratory infections.', 'While asthma cannot be cured, its symptoms can be managed to prevent attacks. Prevention strategies include identifying and avoiding personal triggers, such as pollen, pet dander, or smoke. Using a peak flow meter to monitor lung function, taking prescribed long-term control medications as directed, and getting a flu shot annually are also important steps.', 'There is no cure for asthma, but it is highly treatable. Treatment plans are personalized and usually involve a combination of quick-relief medications (like albuterol inhalers) to open the airways during an attack and long-term control medications (like inhaled corticosteroids) to reduce airway inflammation and prevent future attacks. In some cases, a doctor may recommend allergy shots or other advanced therapies.', '2025-08-17 19:26:01', 'disease_68a22cc92dbb41.35808379.jpg'),
(9, 'Heart Disease', 'Heart disease, also known as cardiovascular disease, is a broad term for a range of conditions that affect the heart. These conditions include diseases of the blood vessels, such as coronary artery disease, heart rhythm problems (arrhythmias), and congenital heart defects. Heart disease is the leading cause of death worldwide. Symptoms can vary but often include chest pain, shortness of breath, and pain or numbness in the arms, legs, or jaw.', 'Many forms of heart disease can be prevented or treated with healthy lifestyle choices. These include maintaining a healthy diet low in saturated fats and cholesterol, regular exercise, managing stress, not smoking, and limiting alcohol consumption. It\'s also important to control underlying conditions like high blood pressure, high cholesterol, and diabetes. Regular check-ups with a doctor are also key for early detection and management.', 'Treatment for heart disease depends on the specific condition and can range from lifestyle changes and medication to medical procedures and surgery. Medications may include drugs to lower cholesterol, control blood pressure, or manage heart rhythms. In more severe cases, procedures like angioplasty or coronary bypass surgery may be necessary to restore blood flow to the heart.', '2025-08-17 19:30:02', 'disease_68a22dba0e5d93.85838814.jpg'),
(10, 'Stroke', 'A stroke occurs when the blood supply to a part of the brain is interrupted or reduced, preventing brain tissue from getting oxygen and nutrients. There are two main types: ischemic stroke (caused by a blood clot) and hemorrhagic stroke (caused by a blood vessel rupture). Symptoms may include sudden numbness or weakness in the face, arm, or leg, especially on one side of the body, confusion, trouble speaking or understanding speech, vision problems, dizziness, and severe headache. Prompt medical attention is critical.', 'Many strokes can be prevented through healthy lifestyle choices. These include controlling high blood pressure, maintaining a balanced diet, exercising regularly, avoiding smoking and excessive alcohol, managing diabetes and cholesterol, and maintaining a healthy weight. Regular medical check-ups are important for monitoring risk factors.', 'Treatment depends on the type of stroke. For ischemic strokes, clot-busting medications or procedures to remove the clot may be used. Hemorrhagic strokes may require surgery or interventions to control bleeding. Rehabilitation, including physical, occupational, and speech therapy, is often necessary to recover lost functions. Preventive medications and lifestyle changes are also recommended to reduce the risk of future strokes.', '2025-08-17 19:38:07', 'disease_68a22f9f702d54.85267298.jpg'),
(11, 'Dengue Fever', 'Dengue fever is a viral infection transmitted to humans through the bite of infected Aedes mosquitoes. It\'s most common in tropical and subtropical climates and can range from mild to severe, sometimes leading to a potentially fatal condition called severe dengue. Symptoms typically include a high fever, severe headache, muscle and joint pain, and a skin rash.', 'The most effective way to prevent dengue is to avoid mosquito bites. This involves using mosquito repellent on your skin and clothes, wearing long-sleeved shirts and pants, and sleeping under a mosquito net, especially in areas with a high risk of transmission. Additionally, it\'s crucial to eliminate mosquito breeding sites around your home by regularly draining and cleaning containers that can hold water, such as buckets, flower pots, and old tires.', 'There is no specific cure for dengue fever, so treatment focuses on relieving symptoms. The most important part of care is to maintain proper hydration by drinking plenty of fluids. Over-the-counter pain relievers like acetaminophen can help manage fever and pain, but it\'s important to avoid aspirin and ibuprofen, as they can increase the risk of bleeding. If symptoms worsen, particularly after the fever breaks, medical attention is necessary, as this could be a sign of severe dengue.', '2025-08-23 19:06:28', 'disease_68aa1134119f46.64009464.png'),
(12, 'Tuberculosis [ TB ]', 'Tuberculosis, or TB, is a potentially serious infectious disease that primarily affects the lungs. It\'s caused by a type of bacterium called Mycobacterium tuberculosis and is spread from person to person through tiny droplets released into the air by coughing or sneezing. While it most commonly attacks the lungs, TB can also affect other parts of the body, such as the brain, spine, and kidneys.', 'The most effective way to prevent the spread of TB is to diagnose and treat active cases promptly. The BCG vaccine, though not always effective against adult pulmonary TB, is widely used in many countries to protect children from severe forms of the disease. For individuals with a latent TB infection (where the bacteria are present but not causing symptoms), preventative therapy can be prescribed to reduce the risk of developing active TB. Proper ventilation in homes and public spaces also helps reduce the concentration of airborne bacteria.', 'TB is a curable disease, but it requires a long course of treatment with several antibiotics, typically lasting six to nine months. It\'s crucial for patients to complete the entire course of medication, even if they feel better, to ensure all the bacteria are killed and to prevent drug resistance. Treatment for drug-resistant forms of TB is more complex and can last for two years or more, using a combination of specialized drugs.', '2025-08-23 19:23:09', 'disease_68aa151d7e4c82.03193473.png'),
(13, 'Measles', 'Measles is a highly contagious viral disease. It spreads through the air from an infected person\'s cough or sneeze. It starts with a high fever, cough, runny nose, and red, watery eyes. A few days later, tiny white spots may appear inside the mouth, followed by a widespread rash of red or reddish-brown spots that starts on the face and spreads down to the rest of the body. Measles can lead to serious complications, especially in young children.', 'The single most effective way to prevent measles is through vaccination. The measles-mumps-rubella (MMR) vaccine is safe and highly effective. It is typically given in two doses: the first dose at 12 to 15 months of age and the second dose at 4 to 6 years of age. Vaccination not only protects the individual but also contributes to \"herd immunity,\" which protects people who cannot be vaccinated. In areas with a measles outbreak, it\'s also important to avoid close contact with anyone who has the disease.', 'There is no specific antiviral treatment for measles. Treatment focuses on managing the symptoms and preventing complications. This includes getting plenty of rest, staying hydrated with fluids, and using fever-reducing medication. Vitamin A supplementation is recommended for children with measles, as it can reduce the risk of eye damage and death. In severe cases, especially those with complications like pneumonia, a person may need to be hospitalized.', '2025-08-23 19:25:57', 'disease_68aa15c54339d0.70330511.png'),
(14, 'Pneumonia', 'Pneumonia is an infection that inflames the air sacs in one or both lungs. The air sacs, or alveoli, may fill with fluid or pus, causing a cough with phlegm or pus, fever, chills, and difficulty breathing. Pneumonia can be caused by various organisms, including bacteria, viruses, and fungi. It can range from mild to life-threatening, with the most severe cases affecting infants, young children, the elderly, and people with weakened immune systems.', 'Several vaccines can help prevent pneumonia caused by specific bacteria or viruses, such as the pneumococcal vaccine and the annual flu shot, as influenza is a common precursor to pneumonia. Practicing good hygiene, like frequent handwashing, and avoiding smoking are also crucial, as smoking damages the lungs and increases the risk of infection. Avoiding close contact with sick people and maintaining a healthy lifestyle can also help keep your immune system strong.', 'Treatment for pneumonia depends on the type and severity of the infection. Bacterial pneumonia is treated with antibiotics. For viral pneumonia, antibiotics are not effective, so a doctor may recommend antiviral medications or simply supportive care, such as rest, fluids, and fever-reducing medication. Hospitalization may be necessary for severe cases, where a patient might need intravenous fluids and oxygen therapy.', '2025-08-23 19:42:55', 'disease_68aa19bf5f2ae9.44531566.png'),
(15, 'Migraine', 'A migraine is a type of severe headache that is often accompanied by other symptoms such as throbbing pain on one side of the head, nausea, vomiting, and extreme sensitivity to light and sound. Migraine attacks can be debilitating and last from a few hours to several days. They are believed to be caused by changes in the brainstem and its interaction with the trigeminal nerve.', 'Prevention strategies for migraines often focus on identifying and avoiding personal triggers, which can include certain foods, stress, sleep changes, or specific scents. Medications can also be prescribed to reduce the frequency and severity of attacks. Maintaining a regular sleep schedule, staying hydrated, and managing stress through techniques like meditation or exercise are also key preventative measures.', 'Treatment for a migraine attack can involve over-the-counter pain relievers for mild cases, while prescription drugs called triptans are often used for more severe attacks to constrict blood vessels and block pain signals. Other treatments include anti-nausea medications and a class of drugs called CGRP inhibitors. Applying a cold pack to the forehead and resting in a dark, quiet room can also provide symptomatic relief.', '2025-08-27 19:29:22', 'disease_68af5c92367488.44597241.png');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `specialty` varchar(255) NOT NULL,
  `city_id` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `user_id`, `first_name`, `last_name`, `email`, `phone`, `address`, `specialty`, `city_id`, `description`, `image_url`) VALUES
(1, 1, 'Jane', 'Smith', 'janesmith@healthcare.com', '555-123-4567', '123 Main Street, Anytown', 'Cardiology', 1, 'Dr. Jane is a board-certified cardiologist with over 10 years of experience.', 'uploads/doctors/68a642eb8a9b6_Jane Smith.png'),
(2, 4, 'Emily', 'Carter', 'emily.carter@healthcare.com', '555-987-6543', '123 Health Ave, Suite 400', 'Dermatology', 2, 'Dr. Emily is a board-certified dermatologist with over 15 years of experience specializing in non-invasive skin treatments and cosmetic procedures.', 'uploads/doctors/68a9de372a1cb_Emily Carter.png'),
(3, 5, 'Sarah', 'Chen', 'sarah.chen@healthcare.com', '555-444-5555', '789 Medical Plaza, Unit 50', 'Pediatrics', 3, 'Dr. Sarah is a compassionate pediatrician with 10 years of experience providing comprehensive care for children of all ages, from infants to adolescents', 'uploads/doctors/68a6439170393_Sarah Chen.png'),
(4, 6, 'Mark', 'Davis', 'mark.davis@healthcare.com', '555-777-8888', '1010 Main Street, Suite 205', 'Internal Medicine', 4, 'Dr. Mark is a highly-respected internal medicine physician with 18 years of clinical experience, focusing on the prevention and management of complex adult diseases.', 'uploads/doctors/68a642d3b2616_Mark Davis.png'),
(5, 7, 'Laura', 'Rodriguez', 'laura.rodriguez@healthcare.com', '555-111-2222', '333 Oak Street, Suite 10', 'Anesthesiology', 5, 'Dr. Laura is a skilled anesthesiologist with 12 years of experience in providing safe and effective anesthesia care for a wide range of surgical procedures.', 'uploads/doctors/68a9ea1a2e6c5_Laura Rodriguez.png'),
(6, 13, 'Alex', 'Johnson', 'alex.johnson@healthcare.com', '555-876-5432', '456 Elm Street, Suite 101', 'Orthopedics', 8, 'Dr. Alex Johnson is a specialist in orthopedic surgery with a focus on sports-related injuries and joint replacement.', 'uploads/doctors/68a9dd74af6db_Alex Johnson.png'),
(7, 14, 'Maya', 'Patel', 'maya.patel@healthcare.com', '555-234-5678', '789 Pine Lane, Building B', 'Neurology', 8, 'Dr. Maya Patel is a board-certified neurologist experienced in treating a wide range of neurological disorders and conditions.', 'uploads/doctors/68a9de822f54c_Maya Patel.png'),
(8, 15, 'Michael', 'Green', 'michael.green@healthcare.com', '555-444-3333', '789 Northwood Drive, Suite 500', 'General Surgery', 2, 'Dr. Michael Green is an experienced general surgeon specializing in a wide range of procedures, including emergency and elective surgeries.', 'uploads/doctors/68a64b10f3494_Michael Green.png'),
(9, 16, 'Ahmed', 'Khan', 'ahmed.khan@healthcare.com', '555-999-8888', '100 Civic Centre, Block B, Tariq Road', 'Cardiology', 9, 'Dr. Ahmed Khan is a highly-respected cardiologist with a focus on preventative care and the treatment of heart conditions.', 'uploads/doctors/68a64a2a54eaf_Ahmed Khan.png'),
(10, 17, 'Faiza', 'Ali', 'faiza.ali@healthcare.com', '555-222-1111', 'A-2, Block 6, Gulshan-e-Iqbal', 'Pediatrics', 9, 'Dr. Faiza Ali is a dedicated pediatrician with a focus on child development and vaccination schedules.', 'uploads/doctors/68a9dd1d469ed_Faiza Ali.png'),
(11, 18, 'Aliyah', 'Khan', 'amna.hassan@healthcare.com', '555-666-7777', 'Street 5, Block A, Phase 4, Defence', 'Dermatology', 9, 'Dr. Amna Hassan is a leading dermatologist specializing in cosmetic and clinical dermatology, with extensive experience in both surgical and non-surgical procedures.', 'uploads/doctors/68a9dffd6d23f_Aliyah Khan.png'),
(12, 19, 'Sana', 'Saleem', 'sana.saleem@healthcare.com', '555-444-1111', '25-C, Street 10, Block 8, Clifton', 'Obstetrics & Gynecology', 9, 'Dr. Sana Saleem is a highly-qualified gynecologist and obstetrician with extensive experience in women\'s health and reproductive care.', 'uploads/doctors/68a64ba57d7ff_Sana Saleem.png'),
(13, 20, 'Rajesh', 'Sharma', 'rajesh.sharma@healthcare.com', '555-333-2222', 'B-4, DLF Cyber City, Phase 2', 'Orthopedics', 10, 'Dr. Rajesh Sharma is a highly experienced orthopedic surgeon specializing in joint replacement and trauma surgery.', 'uploads/doctors/68a64c808682c_Rajesh Sharma.png'),
(14, 21, 'Kim', 'Min Joon', 'minjoon.kim@healthcare.com', '555-789-1234', '21, Teheran-ro 1-gil, Gangnam-gu', 'Plastic Surgery', 12, 'Dr. Kim Min-Joon is a renowned plastic surgeon with extensive experience in both reconstructive and aesthetic procedures.', 'uploads/doctors/68a64d91c8f9a_Kim Min Joon.png'),
(15, 22, 'Fatima', 'Zahra', 'zohra.khan@healthcare.com', '555-888-9999', '101 Clifton Road, Block 5, Phase 5, DHA', 'Pediatrics', 9, 'Dr. Zohra Khan is a leading pediatrician with a passion for providing comprehensive care to infants, children, and adolescents.', 'uploads/doctors/68a9e0333c0de_Fatima Zahra.png'),
(16, 23, 'Can', 'Yilmaz', 'can.yilmaz@healthcare.com', '555-123-9876', 'Istiklal Caddesi, No: 200, Kat: 3', 'Neurology', 11, 'Dr. Can Yılmaz is a highly skilled neurologist specializing in the diagnosis and treatment of conditions affecting the nervous system.', 'uploads/doctors/68a64ec9f0d91_Can Yilmaz.png'),
(17, 28, 'Fatma', 'Ozturk', 'fatma.ozturk@healthcare.com', '555-555-1212', 'Halaskargazi Caddesi, No: 100', 'Pediatrics', 13, 'Dr. Fatma Öztürk is a compassionate pediatrician dedicated to providing excellent healthcare for children and adolescents.', 'uploads/doctors/68a9da3a4d8db_Fatma Ozturk.png'),
(18, 29, 'Neha', 'Singh', 'neha.singh@healthcare.com', '555-987-6543', '12/B, Green Avenue, Vasant Vihar', 'Ophthalmology', 14, 'Dr. Neha Singh is a leading ophthalmologist specializing in the diagnosis and treatment of a wide range of eye disorders.', 'uploads/doctors/68a9db7dc05ed_Neha Singh.png'),
(19, 30, 'Kenji', 'Tanaka', 'kenji.tanaka@healthcare.com', '555-432-8765', '1-1-1 Ginza, Chuo-ku', 'Dentistry', 15, 'Dr. Kenji Tanaka is a dedicated dentist specializing in cosmetic and restorative dentistry, providing comprehensive dental care to all his patients.', 'uploads/doctors/68a9dc68ab6be_Kenji Tanaka.png'),
(20, 31, 'Lea', 'Dubois', 'lea.dubois@healthcare.com', '555-098-7654', '25 Rue de Rivoli, 75001', 'Gastroenterology', 16, 'Dr. Lea Dubois is a dedicated gastroenterologist specializing in the diagnosis and treatment of digestive system disorders.', 'uploads/doctors/68a9e187b3e2b_Lea Dubois.png'),
(21, 32, 'David', 'Chen', 'david.chen@healthcare.com', '555-234-5678', '888 Main Street, Suite 500', 'Cardiology', 17, 'Dr. David Chen is a board-certified cardiologist specializing in the diagnosis and treatment of heart and vascular conditions.', 'uploads/doctors/68a9e2ca5878f_David Chen.png'),
(22, 33, 'Sofia', 'Rossi', 'sofia.rossi@healthcare.com', '555-765-4321', 'Via Roma, 10', 'Cardiology', 18, 'Dr. Sofia Rossi is a highly skilled cardiologist with a focus on preventative heart care and the latest diagnostic techniques.', 'uploads/doctors/68a9e3bf3e4bd_Sofia Rossi.png'),
(23, 34, 'Ricardo', 'Vargas', 'ricardo.vargas@healthcare.com', '555-876-5432', 'Avenida de Mayo 1200', 'Pulmonology', 19, 'Dr. Ricardo Vargas is a highly-trained pulmonologist specializing in the diagnosis and treatment of respiratory system diseases.', 'uploads/doctors/68a9e4daddd53_Ricardo Vargas.png'),
(24, 35, 'Anya', 'Petrova', 'anya.petrova@healthcare.com', '555-901-2345', 'Nevsky Prospekt, 150', 'Pulmonology', 20, 'Dr. Anya Petrova is a compassionate pulmonologist specializing in the diagnosis and treatment of respiratory diseases.', 'uploads/doctors/68a9e62cb2b4d_Anya Petrova.png'),
(25, 36, 'Amir', 'Hussein', 'amir.hussein@healthcare.com', '555-212-3456', '10 Omar Al-Mukhtar Street', 'Cardiology', 21, 'Dr. Amir Hussein is a leading cardiologist with extensive experience in diagnosing and treating heart conditions using the latest medical technologies.', 'uploads/doctors/68a9e74c66e75_Amir Hussein.png'),
(26, 37, 'Sofia', 'Vargas', 'sofia.vargas@healthcare.com', '555-901-2345', 'Calle 5, Esquina 2, Colonia del Valle', 'Psychology', 22, 'Dr. Sofia Vargas is a dedicated psychologist with expertise in cognitive behavioral therapy and counseling for a variety of mental health issues.', 'uploads/doctors/68a9e876609cc_Sofia Vargas.png'),
(27, 38, 'Kai', 'Li', 'kai.li@healthcare.com', '555-777-6666', '188 Fuxing Zhong Lu, Xuhui District', 'Endocrinology', 23, 'Dr. Kai Li is a respected endocrinologist with expertise in diagnosing and treating hormonal imbalances and metabolic disorders.', 'uploads/doctors/68a9e9a25dca5_Kai Li.png'),
(28, 39, 'Helena', 'Santos', 'helena.santos@healthcare.com', '555-432-1098', 'Rua da Liberdade, 100', 'Endocrinology', 24, 'Dr. Helena Santos is a highly-respected endocrinologist specializing in the diagnosis and management of hormonal disorders and diabetes.', 'uploads/doctors/68aa05b4be9b8_Helena Santos.png'),
(29, 40, 'Anton', 'Petrov', 'anton.petrov@healthcare.com', '555-456-7890', 'Ulitsa Tverskaya, 10', 'Orthopedics', 25, 'Dr. Anton Petrov is a leading orthopedic surgeon with extensive experience in joint reconstruction and sports medicine.', 'uploads/doctors/68aa06bd195fc_Anton Petrov.png'),
(30, 41, 'Elena', 'Fischer', 'elena.fischer@healthcare.com', '555-987-6543', 'Schillerstraße 50', 'Psychiatry', 26, 'Dr. Elena Fischer is a compassionate psychiatrist specializing in mood and anxiety disorders, providing personalized therapy and medication management.', 'uploads/doctors/68aa081db6215_Elena Fischer.png'),
(31, 42, 'Lars', 'Hansen', 'lars.hansen@healthcare.com', '555-123-4567', 'Vesterbrogade 100', 'Dentistry', 27, 'Dr. Lars Hansen is a skilled dentist with a focus on preventative care and patient education, ensuring optimal oral health for all his clients.', 'uploads/doctors/68aa09471ee90_Lars Hansen.png');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_availability`
--

CREATE TABLE `doctor_availability` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `availability_date` date NOT NULL,
  `day_of_week` varchar(10) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_availability`
--

INSERT INTO `doctor_availability` (`id`, `doctor_id`, `availability_date`, `day_of_week`, `start_time`, `end_time`, `created_at`) VALUES
(8, 1, '2025-08-26', 'Tuesday', '11:00:00', '23:59:59', '2025-08-20 13:39:43');

-- --------------------------------------------------------

--
-- Table structure for table `medical_news`
--

CREATE TABLE `medical_news` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `publication_date` date NOT NULL,
  `source` varchar(255) NOT NULL,
  `summary` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medical_news`
--

INSERT INTO `medical_news` (`id`, `title`, `publication_date`, `source`, `summary`, `image_url`) VALUES
(1, 'Major Advance in Cancer Therapy Offers New Hope for Patients', '2025-08-19', 'The New England Journal of Medicine', 'A new study published in the journal reports on a revolutionary gene therapy that has shown a 90% success rate in clinical trials for treating a rare form of leukemia. The treatment works by using the patient\'s own immune cells to target and destroy cancerous cells. Researchers believe this approach could be adapted for other types of cancer.', 'news_68a4c47d707657.30629043.jpg'),
(2, 'AI Tool Accelerates Alzheimer\'s Diagnosis', '2025-08-20', 'Science Daily', 'Scientists have developed an artificial intelligence (AI) tool that can accurately detect early signs of Alzheimer\'s disease from brain scans years before symptoms appear. The AI analyzes subtle changes in neural pathways and brain volume, providing a diagnosis with 95% accuracy. This breakthrough could enable earlier intervention and treatment, significantly improving patient outcomes.', 'news_68a4c775177456.52478902.jpg'),
(3, 'New Drug Shows Promise in Treating Type 2 Diabetes', '2025-08-21', 'American Medical Association Journal', 'A new medication, currently in late-stage clinical trials, has demonstrated significant effectiveness in controlling blood sugar levels and promoting weight loss in patients with Type 2 diabetes. The drug works by mimicking a natural hormone that regulates insulin production and appetite. Researchers are optimistic that it could offer a new, more comprehensive treatment option for millions of people worldwide.', 'news_68a4c8fd132353.18218028.jpg'),
(4, 'Promising Results for a Universal Flu Vaccine', '2025-08-22', 'The Lancet', 'A new type of vaccine, designed to protect against all major strains of the influenza virus, has shown positive results in its initial human trials. Unlike traditional flu shots that target a specific strain each year, this universal vaccine focuses on a stable part of the virus that does not mutate. This could eliminate the need for annual vaccinations and provide long-lasting protection against future pandemics.', 'news_68a4c9d4b2fcb2.50024451.jpg'),
(5, 'AI-Powered Wearable Device Predicts Heart Attacks', '2025-08-23', 'Journal of the American College of Cardiology', 'Researchers have developed a new wearable device that uses artificial intelligence to analyze a patient\'s vital signs and heart rhythms in real time. The device has demonstrated the ability to predict a heart attack up to 24 hours in advance with 92% accuracy, allowing for early warning and intervention. This technology could be a game-changer for preventative cardiology, especially for high-risk patients.', 'news_68a4ca7ff17485.31839165.jpg'),
(6, 'Genetic Testing Tool Improves Personalized Medicine for Chronic Pain', '2025-08-24', 'Pain Medicine Journal', 'A new genetic test is helping doctors identify which patients will respond best to specific pain medications. By analyzing a patient\'s unique genetic markers, the tool can predict drug effectiveness and risk of adverse side effects, allowing physicians to create more personalized and effective treatment plans for chronic pain conditions. This approach is expected to reduce trial-and-error prescribing and improve patient quality of life.', 'news_68a4caef829127.72476706.jpg'),
(7, 'New Nanoparticle Drug Delivery System Fights Antibiotic Resistance', '2025-08-25', 'Nature Medicine', 'Researchers have created a revolutionary drug delivery system using targeted nanoparticles to combat antibiotic-resistant bacteria. The nanoparticles are designed to encapsulate powerful antibiotics and deliver them directly into bacterial cells, bypassing the resistance mechanisms that make traditional treatments ineffective. In lab tests, this new method successfully eliminated several \"superbug\" strains without causing harm to surrounding healthy cells. This breakthrough offers a potential solution to the growing global health crisis of antimicrobial resistance.', 'news_68a4d1cf46aa45.30643440.jpg'),
(8, 'Breakthrough in Alzheimer\'s Research - New Drug Shows Promising Results', '2025-08-25', 'The New England Journal of Medicine', 'Researchers have developed a novel medication that targets and removes the beta-amyloid plaques associated with Alzheimer\'s disease. In a phase 2 clinical trial, patients who received the drug showed a significant slowdown in cognitive decline compared to those on a placebo. Further trials are planned to confirm the long-term effectiveness and safety of the treatment.', 'news_68af5404215039.01057234.jpg'),
(9, 'WHO Declares End to Global Polio Health Emergency', '2025-08-20', 'World Health Organization [ WHO ]', 'The World Health Organization has announced the successful eradication of the wild poliovirus in its last remaining endemic region. This milestone follows decades of global vaccination efforts and marks a historic victory for public health. The WHO urges continued vigilance through routine immunizations to prevent future outbreaks.', 'news_68af5484b07800.97871990.avif'),
(10, 'New Study Links Gut Microbiome to Mental Health', '2025-08-18', 'Nature', 'A recent study published in the journal Nature reveals a strong correlation between the diversity of a person\'s gut bacteria and their risk for anxiety and depression. The findings suggest that a healthy gut flora could play a crucial role in maintaining mental well-being, opening the door for new treatments that focus on dietary and probiotic interventions.', 'news_68af54ea74b312.60430950.png'),
(11, 'AI-Powered Nanomedicine Detects Hidden Disease Markers in Blood', '2025-08-27', 'MSUToday', 'An MSU-led research team is combining nanomedicine and artificial intelligence to uncover previously hidden disease markers in the blood. This breakthrough could enable doctors to detect serious conditions like cancer or heart disease much earlier, potentially saving lives and allowing for more targeted therapies.', 'news_68af5559562995.58635039.png'),
(12, 'New Study Links Cognitive Behavioral Therapy to Measurable Brain Changes', '2025-08-27', 'Translational Psychiatry', 'Researchers have demonstrated for the first time that cognitive behavioral therapy (CBT) can lead to measurable changes in the brain\'s structure. The study found an increase in grey matter in emotion-processing regions, providing physical evidence that psychotherapy can be an effective tool for treating mental health conditions.', 'news_68af55d773f621.24575416.png'),
(13, 'Probiotic Supplement Shows Promise in Preventing Osteoporosis', '2025-08-27', 'MSUToday', 'New research suggests that a specific probiotic strain could be a preventative measure against osteoporosis. Scientists are investigating how improving gut health can positively impact bone density, offering a novel approach to a condition that affects millions of people, particularly postmenopausal women.', 'news_68af56db5a7781.15573110.png'),
(14, 'AI-Designed Antibiotics Show Promise Against Superbugs', '2025-08-27', 'The Times of India', 'Researchers at MIT have used generative AI to design two new antibiotics that successfully killed drug-resistant bacteria like MRSA and gonorrhea in mouse models. This is a significant step in the global fight against antimicrobial resistance, as the AI-created compounds are structurally distinct from existing drugs and could offer a new way to combat a growing public health threat.', 'news_68af5880a67364.22590604.png'),
(15, 'FDA Approves First Drug to Treat Fatty Liver Disease', '2025-08-20', 'The New York Times', 'The U.S. Food and Drug Administration (FDA) has approved semaglutide, a drug widely used for weight loss, for a new indication: treating metabolic-associated steatohepatitis (MASH), a progressive form of fatty liver disease. This marks the first time a medication has been approved to treat this condition, offering a new path forward for millions of patients who were previously limited to lifestyle changes.', 'news_68af590b2972e2.48541417.png'),
(16, 'New Universal mRNA Vaccine Eliminates Tumors in Mice', '2025-08-22', 'ScienceDaily', 'Scientists at the University of Florida have developed an experimental mRNA vaccine that doesn\'t target specific cancer proteins. Instead, it \"wakes up\" the immune system, training it to attack tumors as if they were a viral infection. In mouse models, this new vaccine wiped out tumors and boosted the effectiveness of existing cancer treatments, raising hopes for a potential \"off-the-shelf\" universal cancer vaccine.', 'news_68af59d6ea18c7.83133604.png'),
(17, 'FDA Approves At-Home Injection for Alzheimer\'s Treatment', '2025-08-31', 'GoodRx News', 'The FDA has approved a new subcutaneous (under-the-skin) version of the Alzheimer\'s drug Leqembi. This new formulation will allow patients or caregivers to administer the medication at home, offering greater convenience and potentially improving adherence compared to the previous version, which required bi-weekly infusions at a medical office.', 'news_68af5acf9c3dc3.91242678.png');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `address` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `user_id`, `first_name`, `last_name`, `email`, `phone`, `address`) VALUES
(1, 3, 'John', 'Doe', 'johndoe@example.com', '555-987-6543', '456 Elm Street, Anytown'),
(6, 12, 'laiba', 'iqbal', 'laiba@gmail.com', '03152512762', 'hno # abc city'),
(7, 24, 'Liam', 'Chen', 'liam.chen@email.com', '555-123-4567', '1234 Maple Street, Anytown'),
(11, 43, 'Fahad', 'Ali', 'fahad.ali@gmail.com', '0321-1234567', 'ABC City');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(255) NOT NULL,
  `review_text` text NOT NULL,
  `rating` int(11) NOT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `patient_name`, `review_text`, `rating`, `submission_date`) VALUES
(1, 'Shahryar', 'Excellent!', 5, '2025-08-21 15:41:08'),
(2, 'Fahad', 'Good!', 4, '2025-08-21 15:50:50'),
(5, 'John Doe', 'Awesome!', 5, '2025-08-21 16:18:41');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('administrator','doctor','patient') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'janesmith', '$2y$10$pc9/J7fhfvYjYsV/DjZ/VO14y4vIRNlSEm7S7p6sJaQQ6AHi2WQOW', 'doctor'),
(2, 'admin', '$2y$10$SeXc.aYutibbxG53ZomVHOgQUopGKxq2i1n6R9BlfJKZDjvcEbAJe', 'administrator'),
(3, 'johndoe@example.com', '$2y$10$FLK0tRFtQyKnJ3ompGgwLOIqHKAgpaDl7Ih7wH0QxI1jP0xbeb/Km', 'patient'),
(4, 'emilycarter', '$2y$10$LWvTmR8WifGr9iQPRoR.HeTl/X5AIeH9qTmk1zcbXx94GJzEvLetO', 'doctor'),
(5, 'sarahchen', '$2y$10$3iEEKdBVoR5GuOIGubRl9eB/ZyZi2E1DctZyj/m1ZsXeDXNlzayKy', 'doctor'),
(6, 'markdavis', '$2y$10$35RAc.N2FjQ4e.0BG51Jue7/TxbtYrEost2weE.KF5kTJ91bXSBqu', 'doctor'),
(7, 'laurarodriguez', '$2y$10$NG1mQAnQFgfDCwN5Ry0lS.qJ7vHnWGf.WikKqLBw23/qVtkrTG6re', 'doctor'),
(12, 'laiba_1', '$2y$10$D7xuPWNt7horx04S2qv/nO.BFr3t3.pxt5fGBF3gwc6ph4gRzGBI.', 'patient'),
(13, 'alexjohnson', '$2y$10$oqOsCAkkDczDN7CBD88SwuTGrNtXmlO186M7rVFWy/biEIA9pP52S', 'doctor'),
(14, 'mayapatel', '$2y$10$bZ.6ud55g1nsic4T/HGPoO3rpmAeO4mm3vz0RXJbgwtz1/21yxOgu', 'doctor'),
(15, 'michaelgreen', '$2y$10$jtEXyixnS2FboeRS/rY9f.xtQv1bJpRW7XiIXmyGqha5BsbJTCk5.', 'doctor'),
(16, 'ahmedkhan', '$2y$10$k76osMt7CF/jLka0A8agSOsty2bKIev2KR99XDir/w/49FKKqFxNC', 'doctor'),
(17, 'faizaali', '$2y$10$H85hNFZm5MlFfe0qHpmph.0oJugVQFR6FTqEARx7kcN.wSOSQw6pO', 'doctor'),
(18, 'aliyahkhan', '$2y$10$GTnxA/Ma.3JWuPnHUzUmr.Ur4W8l1wmIdnPP5Kr3RIl6CXV1mg7C.', 'doctor'),
(19, 'sanasaleem', '$2y$10$YIpzy5WHZ0amYB.9m8Be.umwWbmFCZfCnEcwKfJT01iDyImmKdnS2', 'doctor'),
(20, 'rajeshsharma', '$2y$10$C23uNp.oU8o9RTscm6VvGu.6zKX8NEqaUfCXWsP7BlSpRwRGk87Di', 'doctor'),
(21, 'kimmin joon', '$2y$10$/JPqTeR3bzxdrC3an5EosO3rjLVDWgqm4I64OGcvcN9edr6Y6vekW', 'doctor'),
(22, 'fatimazahra', '$2y$10$lrycmE3Z/7JzdVPTf6M5OuR7Kuc3m5FCXMtJzFrpI5rMAVUMHTjrO', 'doctor'),
(23, 'canyilmaz', '$2y$10$41Rc0otSWfbgVyD5wzHXJ.5W0I4O6.aivW4aKSPMoDTT0tfvNbjbC', 'doctor'),
(24, 'Liam_C', '$2y$10$qSf9xQIcEvOYLnGXXTR15uTDbyhazwkyG16Fr720CqVaY1La3/rvi', 'patient'),
(28, 'fatmaozturk', '$2y$10$cG2VIwqX7m.YXX6G7QRQ4eVKVAd2QnzKyOriGJkVLLKNgi/3wArnu', 'doctor'),
(29, 'nehasingh', '$2y$10$bOIDcwxS0UXqpb9OqkiPP.3a9HwoBGuh31ZP/51NdVA4n8NIg/HtK', 'doctor'),
(30, 'kenjitanaka', '$2y$10$l0yrTzm2T7cyxs6/I/QQbeHU/hJMwnuKALuTuRQXRporuIVdAdvw6', 'doctor'),
(31, 'leadubois', '$2y$10$ZW0cdav3Q1mDBdwOJjyObuXiyfTju/UG3gEU9YmlMDSQLShILXG66', 'doctor'),
(32, 'davidchen', '$2y$10$AK3iJXL21Mk3Oh99sFRKFel9gYzIuKXtIXUDQZJAQys07RFeSfwRG', 'doctor'),
(33, 'sofiarossi', '$2y$10$ZbN3WTqqh0DPU4kGUAUiEeMICDlxJN4wOO0MNKJ0uBKXqK9ooWN.S', 'doctor'),
(34, 'ricardovargas', '$2y$10$b07Dha7q4g/XQlgE91ZnJ.Kjk5ubZXLgc3GzEF3sGe8LV7Sq1uwve', 'doctor'),
(35, 'anyapetrova', '$2y$10$9C3mqXAY79NZb3/H6Lltw.8KagpemHbtsFOlgRMCjqYWdvxt76Pn2', 'doctor'),
(36, 'amirhussein', '$2y$10$e4cAdueR1DwB/s6vjL1NN.QVawT5DAkw8cUbCDbng7Si1RXv1Jaai', 'doctor'),
(37, 'sofiavargas', '$2y$10$zP77yEPi5Xfa1upG8S0JwOT.l5oIFMM5gmudAhSUzZLZm2dedtyxa', 'doctor'),
(38, 'kaili', '$2y$10$hkNkjiCUmggyqkNAcRiVu.78RLtwDKK4xv5hqPRF4I7xoY72i6gbK', 'doctor'),
(39, 'helenasantos', '$2y$10$yvg0dGjrna5.MSveyOHxl.deiDFsrJoPcrDkhW4PQv0ok.FUl3XyK', 'doctor'),
(40, 'antonpetrov', '$2y$10$zkW68uNRZ4.aJtATjDT8IeS76UI6tZKRTihYyQsF6zrhPyPoUqOsy', 'doctor'),
(41, 'elenafischer', '$2y$10$93zHZOdbAAAR121JWzboA.0hV95BpnOzq2HGpzNYta1CjqBds8NuO', 'doctor'),
(42, 'larshansen', '$2y$10$VsNkeNevsRU5FfFrT7ayF.QhbxPl54lsl9295QhyTMw94vtlwMVVy', 'doctor'),
(43, 'fahad_ali', '$2y$10$SHUqU2dNc091ePZzK59GN.ldF0k.MHf0G4pueUYgbcjSPfqkNC9CO', 'patient');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `content`
--
ALTER TABLE `content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `diseases`
--
ALTER TABLE `diseases`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `city_id` (`city_id`);

--
-- Indexes for table `doctor_availability`
--
ALTER TABLE `doctor_availability`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `medical_news`
--
ALTER TABLE `medical_news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `content`
--
ALTER TABLE `content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `diseases`
--
ALTER TABLE `diseases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `doctor_availability`
--
ALTER TABLE `doctor_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `medical_news`
--
ALTER TABLE `medical_news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `doctors_ibfk_2` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `doctor_availability`
--
ALTER TABLE `doctor_availability`
  ADD CONSTRAINT `doctor_availability_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
