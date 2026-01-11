<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторная работа №9 | Вариант 11 | Иноземцева Арина Дмитриевна | Группа 241-361</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="header-content">
            <img src="logo.png" alt="Логотип университета" class="logo">
            <div>
                <h1>Лабораторная работа №9</h1>
                <p>Иноземцева Арина Дмитриевна | Группа 241-361 | Вариант 11</p>
            </div>
        </div>
    </header>

    <main>
        <h2>Табулирование функции</h2>
        <img src="fun.png" alt="Логотип университета" class="logo">
        
        <?php
        
        
        
        $x = -10;            
        $m_x = $x;  
        $encounting = 10000;     
        $step = 2;         
        $type = 'E';     
        
    
        $min_value = -200;    
        $max_value = 95;    
        
       
        $values = [];
        $i = 0;
        
       
        if ($type == 'B') {
            echo '<ul>';
        } elseif ($type == 'C') {
            echo '<ol>';
        } elseif ($type == 'D') {
            echo '<table>';
            echo '<tr><th>№</th><th>x</th><th>f(x)</th></tr>';
        } elseif ($type == 'E') {
            echo '<div class="block-container">';
        }
        
       
        while ($i < $encounting) {
          
            if ($x <= 10) {
                $f = 10 * $x - 5;
            } elseif ($x < 20) {
                $f = ($x + 3) * $x * $x;
            } else {
              
                if ($x == 25) {
                    $f = 'error';
                } else {
                    $f = 3 / ($x - 25);
                }
            }
            
            if (is_numeric($f)) {
                $f = round($f, 3);
                $values[] = $f;
            }
            
           
            if ($type == 'A') {
                echo 'f(' . $x . ')=' . $f;
                if ($i < $encounting - 1) {
                    echo '<br>';
                }
            } elseif ($type == 'B' || $type == 'C') {
                echo '<li>f(' . $x . ')=' . $f . '</li>';
            } elseif ($type == 'D') {
                echo '<tr>';
                echo '<td>' . ($i + 1) . '</td>';
                echo '<td>' . $x . '</td>';
                echo '<td>' . $f . '</td>';
                echo '</tr>';
            } elseif ($type == 'E') {
                echo '<div class="block-item">f(' . $x . ')=' . $f . '</div>';
            }
            
            
            if (is_numeric($f) && ($f >= $max_value || $f <= $min_value)) {
                echo '<p><strong>Вычисления остановлены:</strong> значение функции вышло за допустимые пределы.</p>';
                break; 
            }
            
            
            $i++;
            $x += $step;
        }
        
        
        if ($type == 'B') {
            echo '</ul>';
        } elseif ($type == 'C') {
            echo '</ol>';
        } elseif ($type == 'D') {
            echo '</table>';
        } elseif ($type == 'E') {
            echo '</div>';
        }
        
        
        if (!empty($values)) {
            echo '<div class="statistics">';
            echo '<h3>Статистика:</h3>';
            
            
            $min = min($values);
            $max = max($values);
            $sum = array_sum($values);
            $avg = $sum / count($values);
            
            echo '<p>Минимальное значение: ' . round($min, 3) . '</p>';
            echo '<p>Максимальное значение: ' . round($max, 3) . '</p>';
            echo '<p>Сумма всех значений: ' . round($sum, 3) . '</p>';
            echo '<p>Среднее арифметическое: ' . round($avg, 3) . '</p>';
            echo '<p>Количество вычисленных значений: ' . count($values) . '</p>';
            echo '</div>';
        }
        ?>
        
        <div class="parameters-info">
            <h3>Использованные параметры:</h3>
            <ul>
                <li>Начальное значение x: <?php echo $m_x; ?></li>
                <li>Шаг изменения: <?php echo $step; ?></li>
                <li>Количество значений: <?php echo $encounting; ?></li>
                <li>Тип верстки: <?php echo $type; ?></li>
                <li>Минимальное значение f(x): <?php echo $min_value; ?></li>
                <li>Максимальное значение f(x): <?php echo $max_value; ?></li>
            </ul>
        </div>
    </main>

    <footer>
        <p>Тип верстки: <?php echo $type; ?> | Лабораторная работа №9 | Вариант 11</p>
        <p>Выполнила: Иноземцева Арина Дмитриевна | Группа 241-361</p>
    </footer>
</body>
</html>