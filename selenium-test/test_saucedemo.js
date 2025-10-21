const { Builder, By, Key, until } = require('selenium-webdriver');

(async function example() {
  // B1: Mở Chrome
  let driver = await new Builder().forBrowser('chrome').build();

  try {
    // B2: Mở trang SauceDemo
    await driver.get('https://www.saucedemo.com');

    // B3: Tìm và nhập username
    let username = await driver.findElement(By.id('user-name'));
    await username.sendKeys('standard_user');

    // B4: Tìm và nhập password
    let password = await driver.findElement(By.id('password'));
    await password.sendKeys('secret_sauce', Key.RETURN);

    // B5: Đợi trang load (chờ title hoặc URL thay đổi)
    await driver.wait(until.urlContains('inventory'), 5000);

    // B6: Kiểm tra đăng nhập thành công bằng tiêu đề trang
    let title = await driver.getTitle();
    console.log('✅ Đăng nhập thành công, title:', title);

    // B7: Thêm sản phẩm đầu tiên vào giỏ hàng
    let addButton = await driver.findElement(By.css('.inventory_item button'));
    await addButton.click();
    console.log('🛒 Đã thêm sản phẩm vào giỏ.');

    // B8: Mở giỏ hàng
    let cartButton = await driver.findElement(By.className('shopping_cart_link'));
    await cartButton.click();

    // B9: Đợi giỏ hàng load và kiểm tra có sản phẩm
    await driver.wait(until.elementLocated(By.className('cart_item')), 5000);
    console.log('✅ Giỏ hàng hiển thị sản phẩm thành công.');

  } catch (err) {
    console.error('❌ Lỗi khi chạy test:', err);
  } finally {
    // B10: Đóng trình duyệt
    await driver.quit();
  }
})();
