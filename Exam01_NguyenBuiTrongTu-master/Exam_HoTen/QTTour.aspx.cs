using System;
using System.Collections.Generic;
using System.Linq;
using System.Web;
using System.Web.UI;
using System.Web.UI.WebControls;
using Exam_HoTen.Models;

namespace Exam_HoTen
{
    public partial class QTTour : System.Web.UI.Page
    {
        TourDAO tourDAO = new TourDAO();
       
        protected void Page_Load(object sender, EventArgs e)
        {
            if (!IsPostBack)
            {
                LoadTour();
            }
        }

        private void LoadTour()
        {
            gvTour.DataSource = tourDAO.getAll();
            gvTour.DataBind();
            lblMessage.Text = "";
        }

        protected void btnSearch_Click(object sender, EventArgs e)
        {
            string tenTour = txtSearch.Text.Trim();
            if (string.IsNullOrEmpty(tenTour))
            {
                LoadTour();
                return;
            }

            List<Tour> searchResult = tourDAO.getTheoTen(tenTour);
            if (searchResult.Count == 0)
            {
                lblMessage.Text = "Không có tour thỏa điều kiện";
                gvTour.DataSource = null;
            }
            else
            {
                gvTour.DataSource = searchResult;
                lblMessage.Text = "";
            }
            gvTour.DataBind();
        }

        protected void btnAddTour_Click(object sender, EventArgs e)
        {
            Response.Redirect("ThemTour.aspx");
        }

        protected void gvTour_PageIndexChanging(object sender, GridViewPageEventArgs e)
        {
            gvTour.PageIndex = e.NewPageIndex;
            LoadTour();
        }

        protected void gvTour_RowEditing(object sender, GridViewEditEventArgs e)
        {
            gvTour.EditIndex = e.NewEditIndex;
            LoadTour();
        }

        protected void gvTour_RowCancelingEdit(object sender, GridViewCancelEditEventArgs e)
        {
            gvTour.EditIndex = -1;
            LoadTour();
        }

        protected void gvTour_RowUpdating(object sender, GridViewUpdateEventArgs e)
        {
            int maTour = Convert.ToInt32(gvTour.DataKeys[e.RowIndex].Value);
            
            GridViewRow row = gvTour.Rows[e.RowIndex];
            TextBox txtDongia = (TextBox)row.FindControl("txtDongia");
            TextBox txtSoNgay = (TextBox)row.FindControl("txtSoNgay");

            Tour tour = new Tour
            {
                MaTour = maTour,
                Dongia = Convert.ToInt32(txtDongia.Text),
                SoNgay = Convert.ToInt32(txtSoNgay.Text)
            };

            int result = tourDAO.Update(tour);
            if (result > 0)
            {
                lblMessage.Text = "Cập nhật thành công!";
                lblMessage.ForeColor = System.Drawing.Color.Green;
            }
            else
            {
                lblMessage.Text = "Cập nhật thất bại!";
                lblMessage.ForeColor = System.Drawing.Color.Red;
            }

            gvTour.EditIndex = -1;
            LoadTour();
        }

        protected void gvTour_RowDeleting(object sender, GridViewDeleteEventArgs e)
        {
            int maTour = Convert.ToInt32(gvTour.DataKeys[e.RowIndex].Value);
            
            Tour tour = new Tour { MaTour = maTour };
            int result = tourDAO.Delete(tour);
            
            if (result > 0)
            {
                lblMessage.Text = "Xóa thành công!";
                lblMessage.ForeColor = System.Drawing.Color.Green;
            }
            else
            {
                lblMessage.Text = "Xóa thất bại!";
                lblMessage.ForeColor = System.Drawing.Color.Red;
            }
            
            LoadTour();
        }
    }
}