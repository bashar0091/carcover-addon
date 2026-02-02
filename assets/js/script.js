jQuery(document).ready(function ($) {
  function initSelect2($select) {
    $select.select2({
      placeholder: $select.data("placeholder") || "Select",
      allowClear: true,
      width: "100%",
      dropdownParent: $select.parent(),
    });

    $select.on("select2:open", function () {
      var searchField = $(".select2-container--open .select2-search__field");
      searchField.attr(
        "placeholder",
        $select.data("searchplaceholder") || "Search...",
      );
    });
  }

  $(".cca-select").each(function () {
    initSelect2($(this));
  });

  function showLoader() {
    if ($(".attribute-filter-loader").length === 0) {
      $(".cca_filter_form").append(
        '<div class="attribute-filter-loader"></div>',
      );
    }
  }

  function hideLoader() {
    $(".attribute-filter-loader").remove();
  }

  $(document).on("select2:select", "#car_cover_type", function (e) {
    var selectedValue = e.params.data.id;
    showLoader();
    $.ajax({
      url: local.ajax_url,
      method: "POST",
      data: {
        action: "cca_select_response",
        selected: selectedValue,
        field: "brand",
      },
      dataType: "json",
      success: function (response) {
        if (response.success) {
          $(".cca_select_brand").html(response.data.html);
          initSelect2($(".cca_select_brand .cca-select"));
        }
      },
      complete: function () {
        hideLoader();
      },
    });
  });

  $(document).on("select2:select", "#car_cover_brand", function (e) {
    var selectedValue = e.params.data.id;
    showLoader();
    $.ajax({
      url: local.ajax_url,
      method: "POST",
      data: {
        action: "cca_select_response",
        selected: selectedValue,
        field: "model",
      },
      dataType: "json",
      success: function (response) {
        if (response.success) {
          $(".cca_select_model").html(response.data.html);
          initSelect2($(".cca_select_model .cca-select"));
        }
      },
      complete: function () {
        hideLoader();
      },
    });
  });
});
