# Tạo 1 Layout trong cms
[![Build Status](https://travis-ci.org/joemccann/dillinger.svg?branch=master)](https://travis-ci.org/joemccann/dillinger)
Để tạo 1 thư mục layout mới trong cms cho bản Desktop: 
VD: ttcv2s thì cấu trúc thư mục sẽ là : module_template/browse/desktop/ttcv2s
gồm 4 thành phần chính :
  - 1/thư mục : assets
  - 2/thư mục : blocks
  - 3/thư mục : layouts
  - 4/file : app_info.ini
# Chi Tiết
### Thư mục : assets
![Build Status](https://i.imgur.com/EtEeNKa.png)
  - tên class: Ttcv2s+LayoutAssets 
  - Array ($js) : chứa các file java script  
  - Array ($css) : chứa các file CSS 
  - Trong repo asset:module_asset cũng cần tạo đúng tên thư mục theo cấu trúc và đặt các lib css,js vào đây.
![Build Status](https://i.imgur.com/HrK8Nz5.png)

### Thư mục : blocks
