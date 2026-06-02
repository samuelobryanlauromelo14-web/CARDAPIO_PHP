<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #fafafa; color: #333; }
        header { background: #fff; border-bottom: 2px solid #e8e8e8; padding: 20px 40px; display: flex; align-items: center; gap: 12px; }
        header h1 { font-size: 22px; font-weight: 700; color: #222; }
        header span.sub { font-size: 13px; color: #999; margin-left: 4px; }
        .container { max-width: 960px; margin: 36px auto; padding: 0 24px; }
        .filtros { display: flex; gap: 10px; margin-bottom: 28px; flex-wrap: wrap; align-items: center; }
        .filtros input { flex: 1; min-width: 200px; padding: 9px 14px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; background: #fff; }
        .filtros select { padding: 9px 14px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; background: #fff; color: #333; }
        .filtros button { padding: 9px 20px; background: #222; color: white; border: none; border-radius: 6px; font-size: 14px; cursor: pointer; }
        .filtros a { padding: 9px 16px; background: #eee; color: #555; border-radius: 6px; text-decoration: none; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,0.07); }
        thead th { background: #f4f4f4; padding: 13px 16px; text-align: left; font-size: 13px; color: #666; font-weight: 600; border-bottom: 1px solid #eee; }
        tbody td { padding: 13px 16px; font-size: 14px; border-bottom: 1px solid #f0f0f0; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #fafafa; }
        .preco { font-weight: 600; color: #2a7a2a; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 500; }
        .badge-sim { background: #e6f4ea; color: #2a7a2a; }
        .badge-nao { background: #fdecea; color: #c0392b; }
        .categoria-tag { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 12px; background: #f0f0f0; color: #555; }
        .total { margin-top: 14px; font-size: 13px; color: #999; }
        .sem-dados { text-align: center; padding: 40px; color: #bbb; font-size: 15px; }
    </style>
</head>
<body>
<header>
    <span style="font-size:26px;">🍽️</span>
    <div>
        <h1>Cardápio do Restaurante</h1>
        <span class="sub">Gerencie seus pratos e bebidas</span>
    </div>
</header>
<div class="container">
