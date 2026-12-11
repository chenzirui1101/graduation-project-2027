/*
 * 微商城管理后台公共脚本（H-ui.admin）
 * 依赖：jQuery、layer
 */
(function (window) {
  var TOKEN_KEY = 'admin_token';
  var PERM_KEY = 'admin_permissions';
  var ADMIN_KEY = 'admin_info';

  var Admin = {
    token: function () {
      return localStorage.getItem(TOKEN_KEY) || '';
    },
    admin: function () {
      try {
        return JSON.parse(localStorage.getItem(ADMIN_KEY) || '{}');
      } catch (e) {
        return {};
      }
    },
    permissions: function () {
      try {
        return JSON.parse(localStorage.getItem(PERM_KEY) || '[]');
      } catch (e) {
        return [];
      }
    },
    hasPerm: function (code) {
      return this.permissions().indexOf(code) !== -1;
    },
    setAuth: function (data) {
      localStorage.setItem(TOKEN_KEY, data.token);
      localStorage.setItem(ADMIN_KEY, JSON.stringify(data.admin || {}));
      localStorage.setItem(PERM_KEY, JSON.stringify(data.permissions || []));
    },
    clearAuth: function () {
      localStorage.removeItem(TOKEN_KEY);
      localStorage.removeItem(ADMIN_KEY);
      localStorage.removeItem(PERM_KEY);
    },
    requireLogin: function () {
      if (!this.token()) {
        location.replace('login.html');
        return false;
      }
      return true;
    },
    toLogin: function () {
      this.clearAuth();
      if (window.top && window.top !== window) {
        window.top.location.replace('login.html');
      } else {
        location.replace('login.html');
      }
    },
    api: function (path) {
      return '/api/admin' + path;
    },
    get: function (path, data, success) {
      this.request({ url: path, data: data, success: success });
    },
    post: function (path, data, success) {
      this.request({ url: path, type: 'POST', data: data, success: success });
    },
    request: function (options) {
      var self = this;
      options = options || {};

      var settings = {
        url: this.api(options.url),
        type: options.type || 'GET',
        dataType: 'json',
        data: options.data || {},
        headers: {
          'user': this.token(),
          'Accept': 'application/json'
        },
        success: function (res) {
          if (res.code === 1) {
            if (options.success) {
              options.success(res.data, res);
            }
            return;
          }

          if (res.code === 0) {
            self.toLogin();
            return;
          }

          if (options.error) {
            options.error(res);
          } else {
            layer.msg(res.msg || '操作失败', { icon: 5, time: 2000 });
          }
        },
        error: function (xhr) {
          var msg = '网络异常，请稍后再试';
          if (xhr.responseJSON && xhr.responseJSON.msg) {
            msg = xhr.responseJSON.msg;
          }
          layer.msg(msg, { icon: 5, time: 2000 });
        }
      };

      if (options.processData === false) {
        settings.processData = false;
        settings.contentType = false;
      }

      $.ajax(settings);
    },
    upload: function (file, success, fail) {
      var formData = new FormData();
      formData.append('file', file);

      this.request({
        url: '/galleries/upload',
        type: 'POST',
        data: formData,
        processData: false,
        success: success,
        error: fail
      });
    },
    logout: function () {
      var self = this;
      this.post('/logout', {}, function () {
        self.clearAuth();
        location.replace('login.html');
      });
    },
    escape: function (value) {
      return String(value === null || value === undefined ? '' : value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    },
    fileSize: function (size) {
      size = Number(size) || 0;
      if (size >= 1024 * 1024) {
        return (size / 1024 / 1024).toFixed(2) + ' MB';
      }
      if (size >= 1024) {
        return (size / 1024).toFixed(1) + ' KB';
      }
      return size + ' B';
    },
    renderPager: function (selector, total, page, pageSize, onChange) {
      var pages = Math.max(1, Math.ceil(total / pageSize));
      var html = '<span class="mr-10">共 ' + total + ' 条，第 ' + page + ' / ' + pages + ' 页</span>';
      html += '<a class="btn btn-default radius size-S' + (page <= 1 ? ' disabled' : '') + '" data-page="' + (page - 1) + '" href="javascript:;">上一页</a> ';
      html += '<a class="btn btn-default radius size-S' + (page >= pages ? ' disabled' : '') + '" data-page="' + (page + 1) + '" href="javascript:;">下一页</a>';

      var $pager = $(selector);
      $pager.html(html);
      $pager.find('a[data-page]').on('click', function () {
        if ($(this).hasClass('disabled')) {
          return;
        }
        onChange(parseInt($(this).attr('data-page'), 10));
      });
    },
    /*
     * 图库选择器：Admin.pickGallery(function(path){ ... })
     */
    pickGallery: function (onSelect) {
      var self = this;
      var page = 1;
      var keyword = '';

      var html = '<div style="padding:15px;">'
        + '<div class="mb-10"><input type="text" id="pickerKeyword" class="input-text radius" placeholder="图片名称" style="width:220px;"> '
        + '<button type="button" id="pickerSearch" class="btn btn-success radius"><i class="Hui-iconfont">&#xe665;</i> 搜索</button> '
        + '<button type="button" id="pickerUpload" class="btn btn-primary radius"><i class="Hui-iconfont">&#xe600;</i> 上传新图片</button>'
        + '<input type="file" id="pickerFile" accept="image/*" style="display:none;"></div>'
        + '<div id="pickerList" style="height:420px;overflow:auto;"></div>'
        + '<div id="pickerPager" class="mt-10 text-c"></div>'
        + '</div>';

      var index = layer.open({
        type: 1,
        title: '从图库选择图片',
        area: ['820px', '600px'],
        content: html
      });

      function load() {
        self.get('/galleries', { page: page, page_size: 30, keyword: keyword }, function (data) {
          var items = data.items || [];
          var box = $('#pickerList').empty();

          if (!items.length) {
            box.html('<div class="text-c c-gray" style="padding:60px 0;">暂无图片</div>');
          }

          $.each(items, function (i, item) {
            var $item = $('<div style="display:inline-block;width:150px;margin:0 10px 15px 0;vertical-align:top;text-align:center;cursor:pointer;"></div>');
            $item.append('<img src="' + self.escape(item.path) + '" style="width:150px;height:110px;object-fit:cover;border:1px solid #e3e3e3;">');
            $item.append('<div class="text-ellipsis" style="margin-top:5px;" title="' + self.escape(item.name) + '">' + self.escape(item.name) + '</div>');
            $item.on('click', function () {
              if (typeof onSelect === 'function') {
                onSelect(item.path);
              }
              layer.close(index);
            });
            box.append($item);
          });

          self.renderPager('#pickerPager', data.total, data.page, data.page_size, function (next) {
            page = next;
            load();
          });
        });
      }

      $('#pickerSearch').on('click', function () {
        keyword = $.trim($('#pickerKeyword').val());
        page = 1;
        load();
      });

      $('#pickerKeyword').on('keydown', function (e) {
        if (e.keyCode === 13) {
          $('#pickerSearch').trigger('click');
        }
      });

      $('#pickerUpload').on('click', function () {
        $('#pickerFile').trigger('click');
      });

      $('#pickerFile').on('change', function () {
        var file = this.files && this.files[0];
        if (!file) {
          return;
        }
        var loading = layer.msg('正在上传...', { icon: 16, time: 0, shade: 0.1 });
        self.upload(file, function () {
          layer.close(loading);
          layer.msg('上传成功', { icon: 1 });
          page = 1;
          load();
        });
        this.value = '';
      });

      load();
    }
  };

  window.Admin = Admin;
})(window);
