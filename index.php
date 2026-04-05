<?php
// Tapşırıq 1. Dəyişənlər və çıxış 
// Elə bir PHP proqramı yazın ki:
// tələbənin adını, yaşını və orta balını dəyişənlərdə saxlasın və aşağıdakı formata uyğun ekrana çıxarsın:
// Mənim adım Əlidir. Mənim 20 yaşım var. Orta balım 87.5-dir.




// $yas = 20;
// $ad = "Ali";
// $GPA = 3.5;

// echo "Mənim adım {$ad}dir. Mənim {$yas} yaşım var. Orta balım {$GPA}-dir.";





// Tapşırıq 2. Şərt operatorları
// Elə bir PHP proqramı yazın ki:
// bir ədədi dəyişəndə saxlasın
// onun müsbət, mənfi və ya sıfır olduğunu yoxlasın və nəticəni ekrana çıxarsın.





// $number = -5;
// if ($number > 0) {
//     echo "Ədəd müsbətdir.";
// } elseif ($number < 0) {
//     echo "Ədəd mənfidir.";
// } else {
//     echo "Ədəd sıfırdır.";
// }







// Tapşırıq 3. Cüt və ya tək
// Elə bir PHP skripti yazın ki:
// tam ədəd qəbul etsin
// if...else vasitəsilə onun cüt və ya tək olduğunu müəyyən etsin
// nəticəni göstərsin.




// $number = 7;
// if ($number % 2 == 0) {
//     echo "Eded cutdur";
// } else {
//     echo "Eded tekdir";
// }





// Tapşırıq 4. Dövrlər
// Elə bir PHP proqramı yazın ki, for dövründən istifadə edərək 1-dən 20-yə qədər ədədləri çap etsin və hər 
// ədədin kvadratını da göstərsin. Nümunə olaraq 1 -> 1, 2 -> 4 formasından istifadə edə bilərsiniz.



// $pow = 1;
// for ( $i = 1; $i <= 20; $i++ ){
//     $pow = $i * $i;
//     echo "{$i} -> {$pow} <br>";
// }





// Tapşırıq 5. Massivlər
// Beş proqramlaşdırma dilindən ibarət indeksli massiv yaradın. 
// Daha sonra massivin bütün elementlərini dövr vasitəsilə çap edin və birinci ilə sonuncu elementi ayrıca göstərin.




// $programmingLanguages = ["PHP", "JavaScript", "Python", "Java", "C++"];\
// foreach ($programmingLanguages as $language) {
//     echo $language . "<br>";
// }
// echo "Birinci element: " . $programmingLanguages[0] . "<br>";
// echo "Sonuncu element: " . $programmingLanguages[4] . "<br>";






// Tapşırıq 6. Assosiativ massivlər
// Tələbə haqqında ad, soyad, yas və ixtisas açarlarından ibarət assosiativ
//  massiv yaradın. Bütün dəyərləri aydın və oxunaqlı formatda ekrana çıxarın.



// $student = [
//     "ad" => "Ali",
//     "soyad" => "Aliyev",
//     "yas" => 20,
//     "ixtisas" => "Proqramlaşdırma"
// ];
// echo "Ad: " . $student["ad"] . "<br>";
// echo "Soyad: " . $student["soyad"] . "<br>";
// echo "Yaş: " . $student["yas"] . "<br>";
// echo "İxtisas: " . $student["ixtisas"] . "<br>";





// Tapşırıq 7. Funksiyalar
// calculateSum($a, $b) adlı funksiya yazın. Funksiya iki parametr qəbul etməli və
//  onların cəmini qaytarmalıdır. Daha sonra funksiyanı nümunə dəyərlərlə çağırın və nəticəni çap edin.





// function calculateSum($a, $b) {
//     return $a + $b;
// }
// $result = calculateSum(5, 10);
// echo $result;







// Tapşırıq 8. Sətir üzərində əməliyyatlar
// Elə bir PHP skripti yazın ki, bir cümləni dəyişəndə saxlasın və həmin cümlənin 
// uzunluğunu, böyük hərflərlə yazılmış formasını və cümlədəki sözlərin sayını ekrana çıxarsın.





// $sentence = "Salam, mən PHP proqramlaşdırma dilini öyrənirəm.";
// $length = strlen($sentence);
// $upperCase = strtoupper($sentence);
// $wordCount = str_word_count($sentence);
// echo "Cümlənin uzunluğu: " . $length . "<br>";
// echo "Böyük hərflərlə: " . $upperCase . "<br>";
// echo "Sözlərin sayı: " . $wordCount . "<br>";
?>