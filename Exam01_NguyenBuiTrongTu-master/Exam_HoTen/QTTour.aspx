<%@ Page Title="" Language="C#" MasterPageFile="~/Layout.Master" AutoEventWireup="true" CodeBehind="QTTour.aspx.cs" Inherits="Exam_HoTen.QTTour" %>

<asp:Content ID="Content1" ContentPlaceHolderID="NoiDung" runat="server">
    
    <h2>Trang quản trị tour</h2>
    <hr />    
   
    <div class="row">
        <div class="col-md-6">
            <div class="input-group">
                <asp:TextBox ID="txtSearch" runat="server" CssClass="form-control" placeholder="Tên Tour"></asp:TextBox>
                <span class="input-group-btn">
                    <asp:Button ID="btnSearch" runat="server" Text="Tra cứu" CssClass="btn btn-primary" OnClick="btnSearch_Click" />
                </span>
            </div>
        </div>
        <div class="col-md-6 text-right">
            <asp:Button ID="btnAddTour" runat="server" Text="Thêm Tour Mới" CssClass="btn btn-success" OnClick="btnAddTour_Click" />
        </div>
    </div>
    <br />

    <asp:Label ID="lblMessage" runat="server" Text="" ForeColor="Red"></asp:Label>
    <asp:GridView ID="gvTour" runat="server" AutoGenerateColumns="False" CssClass="table table-bordered" AllowPaging="True" PageSize="5" OnPageIndexChanging="gvTour_PageIndexChanging" OnRowEditing="gvTour_RowEditing" OnRowCancelingEdit="gvTour_RowCancelingEdit" OnRowUpdating="gvTour_RowUpdating" OnRowDeleting="gvTour_RowDeleting" DataKeyNames="MaTour">
        <Columns>
            <asp:BoundField DataField="MaTour" HeaderText="Mã Tour" ReadOnly="True" />
            <asp:BoundField DataField="TenTour" HeaderText="Tên Tour" ReadOnly="True" />
            <asp:TemplateField HeaderText="Hình Ảnh">
                <ItemTemplate>
                    <asp:Image ID="Image1" runat="server" ImageUrl='<%# "~/Hinh_Tour/" + Eval("Hinh") %>' Width="100px" Height="80px" />
                </ItemTemplate>
            </asp:TemplateField>
            <asp:TemplateField HeaderText="Chương Trình">
                <ItemTemplate>
                    <asp:Label ID="lblChuongTrinh" runat="server" Text='<%# Eval("ChuongTrinh") %>'></asp:Label>
                </ItemTemplate>
            </asp:TemplateField>
            <asp:TemplateField HeaderText="Đơn Giá">
                <ItemTemplate>
                    <asp:Label ID="lblDongia" runat="server" Text='<%# Eval("Dongia", "{0:N0} VNĐ") %>'></asp:Label>
                </ItemTemplate>
                <EditItemTemplate>
                    <asp:TextBox ID="txtDongia" runat="server" Text='<%# Eval("Dongia") %>' CssClass="form-control"></asp:TextBox>
                </EditItemTemplate>
            </asp:TemplateField>
            <asp:TemplateField HeaderText="Số Ngày">
                <ItemTemplate>
                    <asp:Label ID="lblSoNgay" runat="server" Text='<%# Eval("SoNgay") %>'></asp:Label>
                </ItemTemplate>
                <EditItemTemplate>
                    <asp:TextBox ID="txtSoNgay" runat="server" Text='<%# Eval("SoNgay") %>' CssClass="form-control"></asp:TextBox>
                </EditItemTemplate>
            </asp:TemplateField>
            <asp:CommandField ShowEditButton="True" ButtonType="Button" ControlStyle-CssClass="btn btn-warning btn-sm" />
            <asp:TemplateField ShowHeader="False">
                <ItemTemplate>
                    <asp:Button ID="btnDelete" runat="server" CommandName="Delete" Text="Xóa" CssClass="btn btn-danger btn-sm" OnClientClick="return confirm('Bạn có chắc chắn muốn xóa tour này không?');" />
                </ItemTemplate>
            </asp:TemplateField>
        </Columns>
    </asp:GridView>

</asp:Content>
