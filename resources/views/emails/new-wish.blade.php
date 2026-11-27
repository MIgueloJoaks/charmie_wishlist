<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo deseo en Charmie Wishlist</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #fff1f2; margin: 0; padding: 24px; color: #374151;">
    <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 540px; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(244, 63, 94, 0.08); border: 1px solid #fecdd3;">
        <!-- Header -->
        <tr>
            <td style="background: linear-gradient(135deg, #f43f5e 0%, #fb7185 100%); padding: 32px 24px; text-align: center; color: #ffffff;">
                <div style="font-size: 32px; margin-bottom: 8px;">🎄✨</div>
                <h1 style="margin: 0; font-size: 22px; font-weight: 700; letter-spacing: -0.5px;">Charmie Wishlist</h1>
                <p style="margin: 6px 0 0 0; font-size: 14px; opacity: 0.95;">¡Tu personita favorita acaba de actualizar sus deseos navideños!</p>
            </td>
        </tr>

        <!-- Body -->
        <tr>
            <td style="padding: 28px 24px;">
                <p style="font-size: 15px; margin-top: 0; line-height: 1.5;">
                    Hola, <strong>{{ $author->name }}</strong> ha añadido un nuevo regalo que le encantaría recibir:
                </p>

                <!-- Product Card -->
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #fff7ed; border: 1px solid #fed7aa; border-radius: 12px; margin: 20px 0; overflow: hidden;">
                    @if ($wishItem->image_url)
                    <tr>
                        <td align="center" style="padding: 16px 16px 8px 16px;">
                            <img src="{{ $wishItem->image_url }}" alt="{{ $wishItem->title }}" style="max-width: 100%; max-height: 240px; border-radius: 8px; object-fit: cover;">
                        </td>
                    </tr>
                    @endif
                    <tr>
                        <td style="padding: 16px;">
                            <div style="display: inline-block; font-size: 12px; font-weight: 600; color: #c2410c; background-color: #ffedd5; padding: 3px 8px; border-radius: 9999px; text-transform: uppercase;">
                                {{ $wishItem->store_name ?? 'Tienda recomendada' }}
                            </div>
                            <h2 style="margin: 10px 0 6px 0; font-size: 18px; color: #1f2937; line-height: 1.3;">
                                {{ $wishItem->title }}
                            </h2>

                            @if ($wishItem->estimated_price)
                            <p style="margin: 4px 0 10px 0; font-size: 16px; font-weight: 700; color: #e11d48;">
                                ${{ number_format($wishItem->estimated_price, 0, ',', '.') }} {{ $wishItem->currency }}
                            </p>
                            @endif

                            @if ($wishItem->notes)
                            <div style="background-color: #ffffff; border-radius: 8px; padding: 10px; margin-top: 10px; font-size: 13px; color: #6b7280; font-style: italic;">
                                💬 "{{ $wishItem->notes }}"
                            </div>
                            @endif

                            <div style="margin-top: 16px; text-align: center;">
                                <a href="{{ $wishItem->product_url }}" target="_blank" style="display: inline-block; background-color: #f43f5e; color: #ffffff; font-size: 14px; font-weight: 600; text-decoration: none; padding: 10px 20px; border-radius: 8px;">
                                    Ver en la tienda 🔗
                                </a>
                            </div>
                        </td>
                    </tr>
                </table>

                <p style="font-size: 13px; color: #9ca3af; text-align: center; margin-top: 24px; line-height: 1.4;">
                    🤫 <em>Recuerda que en la web puedes marcar este regalo en secreto como "Ya lo compré" sin que {{ $author->name }} se entere.</em>
                </p>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="background-color: #fafaf9; padding: 16px; text-align: center; font-size: 12px; color: #a8a29e; border-top: 1px solid #f5f5f4;">
                Charmie Wishlist • Creado con amor para Navidad ❤️🎄
            </td>
        </tr>
    </table>
</body>
</html>
