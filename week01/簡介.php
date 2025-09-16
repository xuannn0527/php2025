<!DOCTYPE html>
<html lang="zh-TW">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" type="text/css" href="my.css" />
  <title>詳細自我介紹</title>
  <style>

    h1 {
      text-align: center;
    }
    table {
      width: 80vw;
      margin: auto;
      /* border-spacing: 5px; */
      background-color: bisque;
    }
    table, th, td {
      border: 1px solid blueviolet;
    }
    th,thead {
      background-color: darkblue;
      color: white;
    }
    tfoot{
      background-color: blueviolet;
      color: white;
    }
    th, td {
      padding: 5px;
      
    }
    /* td {
      text-align: right;
    } */
  </style>
</head>

<body>
  <h1>自我介紹</h1>
  <table>
    <colgroup>
      <col span="2" style="width:10vw;">
      <col span="1" style="width:20vw">
    </colgroup>
    <tr>
      <th>姓名</th>
      <th>劉家瑄</th>
      <th>現在就讀</th>
      <th>輔大資管系</th>
      <th bgcolor=bisque rowspan="2">
        <img src="照片.jpg" 
        height="200vh" 
        alt="my photo" />
      </th>
    </tr>

    <tr>
      <td bgcolor="darkblue" style="color: white;">背景</td>
      <td colspan="3">在資訊管理方面，我具有相關的知識和經驗。</td>
      
    </tr>
    <tr>
      <td bgcolor="darkblue" style="color: white;">專業技能</td>
      <td colspan="4">
        <ul>
            <li>處理資訊</li>
            <li>管理能力</li>
       </ul>
    </td>
      
    </tr>
    <tr>
      <td bgcolor="darkblue" style="color: white;">經歷</td>
      <td colspan="4">
        <ul>
            <li>處理資訊</li>
            <li>管理能力</li>
       </ul>
    </td>
    </tr>
    <tr >
        <td bgcolor="darkblue" style="color: white;">學歷</td>
        <td colspan="4">輔仁大學資管系學生</td>
    </tr>
  </table>
  
  
</body>
</html>